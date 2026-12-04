<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\MasterData\MasterDataCacheService;
use App\Services\Reports\ImageValidationClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ImageDetectController extends Controller
{
    public function __construct(
        public ImageValidationClient $validationClient,
        public MasterDataCacheService $masterData,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'confidence' => ['nullable', 'numeric', 'min:0.05', 'max:0.95'],
        ]);

        $outcome = $this->validationClient->detectObjects(
            $request->file('image'),
            isset($validated['confidence']) ? (float) $validated['confidence'] : null,
        );

        $categories = $this->masterData->categories()->keyBy('slug');
        $detections = [];
        $suggestedCategory = null;

        foreach ($outcome['detections'] ?? [] as $item) {
            $rawClass = strtolower(trim((string) ($item['raw_class'] ?? '')));
            $slug = $item['suggested_category_slug'] ?? $this->resolveCategorySlug($rawClass);
            $cat = is_string($slug) && $categories->has($slug) ? $categories->get($slug) : null;

            $enriched = [
                'label' => (string) ($item['label'] ?? 'object'),
                'raw_class' => (string) ($item['raw_class'] ?? ''),
                'confidence' => (float) ($item['confidence'] ?? 0.0),
                'confidence_pct' => (int) round(((float) ($item['confidence'] ?? 0.0)) * 100),
                'bbox' => $item['bbox'] ?? [],
                'bbox_norm' => $item['bbox_norm'] ?? [],
                'category_id' => $cat instanceof Category ? $cat->id : null,
                'category_slug' => $cat instanceof Category ? $cat->slug : $slug,
                'category_label' => $cat instanceof Category
                    ? ($cat->parent ? $cat->parent->label().' — '.$cat->label() : $cat->label())
                    : null,
            ];

            if ($suggestedCategory === null && $enriched['category_id'] !== null) {
                $suggestedCategory = [
                    'id' => $enriched['category_id'],
                    'slug' => $enriched['category_slug'],
                    'label' => $enriched['category_label'],
                ];
            }

            $detections[] = $enriched;
        }

        return response()->json([
            'available' => (bool) ($outcome['available'] ?? false),
            'model_version' => $outcome['model_version'] ?? null,
            'image_width' => $outcome['image_width'] ?? null,
            'image_height' => $outcome['image_height'] ?? null,
            'detections' => $detections,
            'suggested_category' => $suggestedCategory,
            'processing_summary' => $outcome['processing_summary'] ?? [],
            'reason' => $outcome['reason'] ?? null,
        ]);
    }

    protected function resolveCategorySlug(string $rawClass): ?string
    {
        return match ($rawClass) {
            'cell phone', 'mobile phone', 'telephone', 'corded phone', 'ipod' => 'mobile-phones',
            'laptop', 'keyboard', 'computer keyboard', 'tablet computer' => 'laptops-tablets',
            'mouse', 'computer mouse', 'remote', 'remote control', 'flashlight', 'microphone', 'power bank', 'hair dryer', 'hair drier', 'calculator' => 'electronics',
            'backpack' => 'backpacks-bags',
            'handbag', 'wallet', 'briefcase' => 'wallets-purses',
            'suitcase', 'luggage and bags' => 'luggage',
            'clock', 'watch', 'earrings', 'necklace', 'ring', 'bracelet', 'jewelry', 'fashion accessory' => 'jewelry-watches',
            'sunglasses', 'eyeglasses', 'glasses', 'goggles' => 'eyewear',
            'keys', 'keycard' => 'keys',
            'id card' => 'government-ids',
            'passport' => 'passports',
            'bank card' => 'bank-cards',
            'camera' => 'cameras-action-cams',
            'headphones' => 'audio-wearables',
            'tie', 'hat', 'sun hat', 'footwear', 'sandal', 'swimwear', 'boot', 'high heels' => 'clothing-beachwear',
            'umbrella', 'bottle', 'cup', 'mug', 'coffee cup', 'book', 'scissors', 'pen', 'flower', 'lily', 'rose', 'sunflower', 'houseplant', 'potted plant', 'cash' => 'others',
            default => null,
        };
    }
}
