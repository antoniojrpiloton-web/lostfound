<?php

namespace App\Services\MasterData;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Throwable;

class AdminListFilterService
{
    public function __construct(public MasterDataCacheService $masterData) {}

    /**
     * Resolve the selected category ID together with any direct child subcategory IDs.
     *
     * @return list<int>
     */
    public function resolveCategoryIds(Request $request): array
    {
        $categoryId = (int) $request->integer('category_id');
        if ($categoryId <= 0) {
            return [];
        }

        $categories = $this->masterData->categories();
        if ($categories->firstWhere('id', $categoryId) === null) {
            return [];
        }

        $childIds = $categories->where('parent_id', $categoryId)->pluck('id')->all();

        return array_values(array_unique(array_map('intval', array_merge([$categoryId], $childIds))));
    }

    /**
     * Filter a query by selected category ID (directly or across related report relations).
     *
     * @param  list<string>  $relations
     */
    public function applyCategoryFilter(Builder $query, Request $request, array $relations = []): void
    {
        $ids = $this->resolveCategoryIds($request);
        if ($ids === []) {
            return;
        }

        if ($relations === []) {
            $query->whereIn('category_id', $ids);

            return;
        }

        if (count($relations) === 1) {
            $query->whereHas($relations[0], fn (Builder $q): Builder => $q->whereIn('category_id', $ids));

            return;
        }

        $query->where(function (Builder $outer) use ($relations, $ids): void {
            foreach ($relations as $relation) {
                $outer->orWhereHas($relation, fn (Builder $q): Builder => $q->whereIn('category_id', $ids));
            }
        });
    }

    /**
     * Filter a query by inclusive date_from / date_to query parameters.
     */
    public function applyDateRangeFilter(Builder $query, Request $request, string $column, bool $isDateTime = true): void
    {
        $from = $this->parseDate($request->filled('date_from') ? (string) $request->string('date_from') : null);
        $to = $this->parseDate($request->filled('date_to') ? (string) $request->string('date_to') : null);

        if ($from !== null && $to !== null && $from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        if ($from !== null) {
            $query->where($column, '>=', $isDateTime ? $from->copy()->startOfDay() : $from->toDateString());
        }

        if ($to !== null) {
            $query->where($column, '<=', $isDateTime ? $to->copy()->endOfDay() : $to->toDateString());
        }
    }

    protected function parseDate(?string $value): ?CarbonInterface
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $trimmed)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $trimmed);
        } catch (Throwable) {
            return null;
        }
    }
}
