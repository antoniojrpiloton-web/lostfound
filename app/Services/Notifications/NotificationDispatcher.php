<?php

namespace App\Services\Notifications;

use App\Enums\NotificationDeliveryStatus;
use App\Models\NotificationDelivery;
use App\Models\User;
use App\Notifications\SystemEventNotification;
use App\Services\MasterData\MasterDataCacheService;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Throwable;

class NotificationDispatcher
{
    public const CACHE_PENDING_MAIL_KEY = 'blf.notifications.has_pending_mail';

    public function __construct(public MasterDataCacheService $masterData) {}

    public function send(
        ?User $recipient,
        string $eventKey,
        string $title,
        string $body,
        ?string $actionUrl = null,
        array $meta = [],
        bool $databaseOnly = false,
        ?bool $deferMail = null,
    ): void {
        if (! $recipient instanceof User) {
            return;
        }

        $emailEnabled = (bool) $this->masterData->setting('notifications.email_enabled', false);
        $shouldSendMail = $emailEnabled && ! $databaseOnly;
        $shouldDeferMail = $shouldSendMail && ($deferMail ?? ! app()->runningUnitTests());

        if ($shouldDeferMail) {
            $notificationId = (string) Str::uuid();
            $dbNotification = new SystemEventNotification(
                eventKey: $eventKey,
                title: $title,
                body: $body,
                actionUrl: $actionUrl,
                channels: ['database'],
                meta: $meta,
            );
            $dbNotification->id = $notificationId;

            $dbDelivery = NotificationDelivery::query()->create([
                'notification_id' => $notificationId,
                'user_id' => $recipient->id,
                'channel' => 'database',
                'notification_type' => $eventKey,
                'status' => NotificationDeliveryStatus::Queued,
                'attempts' => 1,
            ]);

            try {
                $recipient->notifyNow($dbNotification);

                $dbDelivery->forceFill([
                    'status' => NotificationDeliveryStatus::Sent,
                    'sent_at' => now(),
                ])->save();
            } catch (Throwable $exception) {
                $dbDelivery->forceFill([
                    'status' => NotificationDeliveryStatus::Failed,
                    'error' => $exception->getMessage(),
                ])->save();

                return;
            }

            NotificationDelivery::query()->create([
                'notification_id' => $notificationId,
                'user_id' => $recipient->id,
                'channel' => 'mail',
                'notification_type' => $eventKey,
                'status' => NotificationDeliveryStatus::Queued,
                'attempts' => 0,
            ]);

            Cache::put(self::CACHE_PENDING_MAIL_KEY, true, 300);

            return;
        }

        $channels = $shouldSendMail ? ['database', 'mail'] : ['database'];

        $notification = new SystemEventNotification(
            eventKey: $eventKey,
            title: $title,
            body: $body,
            actionUrl: $actionUrl,
            channels: $channels,
            meta: $meta,
        );

        foreach ($channels as $channel) {
            $delivery = NotificationDelivery::query()->create([
                'notification_id' => null,
                'user_id' => $recipient->id,
                'channel' => $channel,
                'notification_type' => $eventKey,
                'status' => NotificationDeliveryStatus::Queued,
                'attempts' => 1,
            ]);

            try {
                if ($channel === $channels[0]) {
                    $recipient->notify($notification);
                }

                $delivery->forceFill([
                    'status' => NotificationDeliveryStatus::Sent,
                    'sent_at' => now(),
                ])->save();
            } catch (Throwable $exception) {
                $delivery->forceFill([
                    'status' => NotificationDeliveryStatus::Failed,
                    'error' => $exception->getMessage(),
                ])->save();
            }
        }
    }

    public function hasPendingMail(): bool
    {
        return (bool) Cache::get(self::CACHE_PENDING_MAIL_KEY, false);
    }

    /**
     * Send queued email notifications in the background without requiring a queue worker.
     *
     * @return array{sent: int, failed: int, remaining: int}
     */
    public function flushQueuedMail(int $limit = 10): array
    {
        $result = ['sent' => 0, 'failed' => 0, 'remaining' => 0];

        $lock = Cache::lock('blf.notifications.flush_mail_lock', 30);

        if (! $lock->get()) {
            $result['remaining'] = NotificationDelivery::query()
                ->where('channel', 'mail')
                ->where('status', NotificationDeliveryStatus::Queued->value)
                ->count();

            return $result;
        }

        try {
            $deliveries = NotificationDelivery::query()
                ->with('user')
                ->where('channel', 'mail')
                ->where('status', NotificationDeliveryStatus::Queued->value)
                ->whereNotNull('notification_id')
                ->orderBy('id')
                ->limit($limit)
                ->get();

            foreach ($deliveries as $delivery) {
                $recipient = $delivery->user;
                $dbNotification = DatabaseNotification::query()->find($delivery->notification_id);

                if (! $recipient instanceof User || ! $dbNotification instanceof DatabaseNotification) {
                    $delivery->forceFill([
                        'status' => NotificationDeliveryStatus::Failed,
                        'attempts' => $delivery->attempts + 1,
                        'error' => 'Recipient or notification payload not found.',
                    ])->save();
                    $result['failed']++;

                    continue;
                }

                $data = is_array($dbNotification->data) ? $dbNotification->data : [];

                $mailNotification = new SystemEventNotification(
                    eventKey: (string) ($data['event'] ?? $delivery->notification_type),
                    title: (string) ($data['title'] ?? config('app.name')),
                    body: (string) ($data['body'] ?? ''),
                    actionUrl: isset($data['action_url']) ? (string) $data['action_url'] : null,
                    channels: ['mail'],
                    meta: is_array($data['meta'] ?? null) ? $data['meta'] : [],
                );

                try {
                    $recipient->notifyNow($mailNotification);

                    $delivery->forceFill([
                        'status' => NotificationDeliveryStatus::Sent,
                        'attempts' => $delivery->attempts + 1,
                        'sent_at' => now(),
                        'error' => null,
                    ])->save();
                    $result['sent']++;
                } catch (Throwable $exception) {
                    $delivery->forceFill([
                        'status' => NotificationDeliveryStatus::Failed,
                        'attempts' => $delivery->attempts + 1,
                        'error' => $exception->getMessage(),
                    ])->save();
                    $result['failed']++;
                }
            }

            $remaining = NotificationDelivery::query()
                ->where('channel', 'mail')
                ->where('status', NotificationDeliveryStatus::Queued->value)
                ->whereNotNull('notification_id')
                ->count();

            if ($remaining === 0) {
                Cache::forget(self::CACHE_PENDING_MAIL_KEY);
            } else {
                Cache::put(self::CACHE_PENDING_MAIL_KEY, true, 300);
            }

            $result['remaining'] = $remaining;
        } finally {
            $lock->release();
        }

        return $result;
    }
}
