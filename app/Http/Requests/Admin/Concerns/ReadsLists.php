<?php

namespace App\Http\Requests\Admin\Concerns;

/**
 * Turns text typed into one field into a list.
 */
trait ReadsLists
{
    /**
     * @return list<string>
     */
    private function commaList(?string $text): array
    {
        return $this->cleanList(explode(',', (string) $text));
    }

    /**
     * @return list<string>
     */
    private function lineList(?string $text): array
    {
        return $this->cleanList(preg_split('/\R/u', (string) $text) ?: []);
    }

    /**
     * @param  array<int, string>  $items
     * @return list<string>
     */
    private function cleanList(array $items): array
    {
        return array_values(array_unique(array_filter(array_map(trim(...), $items), fn (string $item): bool => $item !== '')));
    }
}
