<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * For content the admin can publish, hide and put in order.
 */
trait ManagedInAdmin
{
    /**
     * @param  Builder<static>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * @param  Builder<static>  $query
     */
    public function scopeInDisplayOrder(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Save a new entry at the top of the list.
     */
    public function saveFirst(): void
    {
        DB::transaction(function (): void {
            static::query()->increment('sort_order');

            $this->sort_order = 0;
            $this->save();
        });
    }

    /**
     * Swap places with the entry above or below. Does nothing at the end of the list.
     *
     * @param  'up'|'down'  $direction
     */
    public function move(string $direction): void
    {
        DB::transaction(function () use ($direction): void {
            $ids = static::query()->inDisplayOrder()->lockForUpdate()->pluck('id')->all();
            $from = array_search($this->id, $ids, true);
            $to = $direction === 'up' ? $from - 1 : $from + 1;

            if ($from === false || ! isset($ids[$to])) {
                return;
            }

            [$ids[$from], $ids[$to]] = [$ids[$to], $ids[$from]];

            foreach ($ids as $position => $id) {
                static::query()->whereKey($id)->where('sort_order', '!=', $position)->update(['sort_order' => $position]);
            }
        });
    }
}
