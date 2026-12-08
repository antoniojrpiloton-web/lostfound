<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Symfony\Component\Mime\Email;

class SystemEventNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public string $eventKey,
        public string $title,
        public string $body,
        public ?string $actionUrl = null,
        public array $channels = ['database'],
        public array $meta = [],
    ) {}

    public function backoff(): array
    {
        return [30, 120, 300];
    }

    public function via(object $notifiable): array
    {
        return $this->channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $customSubject = isset($this->meta['mail_subject']) && trim((string) $this->meta['mail_subject']) !== ''
            ? trim((string) $this->meta['mail_subject'])
            : null;

        $mail = (new MailMessage)
            ->subject('['.config('app.name').'] '.($customSubject ?? $this->title))
            ->greeting(__('Hello :name,', ['name' => $notifiable->name ?? __('User')]));

        if ($customSubject !== null && $customSubject !== $this->title) {
            $mail->line('**'.$this->title.'**');
        }

        $mail->line($this->body);

        $threadId = isset($this->meta['mail_thread_id']) && trim((string) $this->meta['mail_thread_id']) !== ''
            ? trim((string) $this->meta['mail_thread_id'])
            : null;

        if ($threadId !== null) {
            $mail->withSymfonyMessage(function (Email $message) use ($threadId): void {
                $headers = $message->getHeaders();
                $headers->addTextHeader('In-Reply-To', $threadId);
                $headers->addTextHeader('References', $threadId);
            });
        }

        $summary = $this->meta['mail_summary'] ?? [];
        if (is_array($summary) && $summary !== []) {
            $mail->line('---');
            foreach ($summary as $label => $value) {
                if ($value !== null && trim((string) $value) !== '') {
                    $mail->line('**'.$label.':** '.$value);
                }
            }
        }

        $conversation = $this->meta['conversation'] ?? [];
        if (is_array($conversation) && $conversation !== []) {
            $mail->line('---');
            $mail->line('**'.__('Claim Conversation & Updates').'**');

            foreach ($conversation as $entry) {
                $sender = trim((string) ($entry['sender'] ?? __('System')));
                $action = trim((string) ($entry['action'] ?? ''));
                $timestamp = trim((string) ($entry['timestamp'] ?? ''));
                $message = trim((string) ($entry['message'] ?? ''));

                $headerParts = array_filter([$action, $timestamp]);
                $headerSuffix = $headerParts !== [] ? ' — *'.implode(' · ', $headerParts).'*' : '';

                $mail->line('**'.$sender.'**'.$headerSuffix);

                if ($message !== '') {
                    $mail->line('> '.str_replace(["\r\n", "\r", "\n"], ' ', $message));
                }
            }
        }

        if ($this->actionUrl !== null) {
            $mail->action(__('View Details'), $this->actionUrl);
        }

        return $mail->line(__('Thank you for using Boracay Lost and Found System.'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event' => $this->eventKey,
            'title' => $this->title,
            'body' => $this->body,
            'action_url' => $this->actionUrl,
            'meta' => $this->meta,
        ];
    }
}
