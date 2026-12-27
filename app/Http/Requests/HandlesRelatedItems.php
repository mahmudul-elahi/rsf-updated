<?php

namespace App\Http\Requests;

trait HandlesRelatedItems
{
    /**
     * The chosen related items without empty or repeated ones, or nothing when the form did not send them.
     *
     * @return array{related_items?: array<int, string>}
     */
    protected function relatedItemsData(): array
    {
        /** @var array<int, string|null>|null $items */
        $items = $this->validated('related_items');

        return $items === null ? [] : ['related_items' => array_values(array_unique(array_filter($items)))];
    }
}
