<?php

namespace App\Http\Requests;

use App\Models\Menu;
use Illuminate\Validation\Rule;

class UpdateMenuRequest extends StoreMenuRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Menu $menu */
        $menu = $this->route('menu');

        $rules = parent::rules();
        $rules['parent_id'] = [
            ...$rules['parent_id'],
            Rule::notIn([$menu->id]),
            Rule::prohibitedIf(fn (): bool => $menu->children()->exists()),
        ];

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            ...parent::messages(),
            'parent_id.not_in' => 'An item cannot go under itself.',
            'parent_id.prohibited' => 'This item has sub-items, so it has to stay at the top level.',
        ];
    }
}
