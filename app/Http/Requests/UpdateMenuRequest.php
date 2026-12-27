<?php

namespace App\Http\Requests;

use App\Enums\MenuLocation;
use App\Models\Menu;
use Illuminate\Validation\Rule;

class UpdateMenuRequest extends StoreMenuRequest
{
    /**
     * Editing a link never moves it to the other menu.
     */
    public function location(): MenuLocation
    {
        return $this->menu()->location();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['parent_id'] = [
            ...$rules['parent_id'],
            Rule::notIn([$this->menu()->id]),
            Rule::prohibitedIf(fn (): bool => $this->menu()->children()->exists()),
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
            'parent_id.not_in' => 'A link cannot go under itself.',
            'parent_id.prohibited' => $this->location() === MenuLocation::FOOTER
                ? 'The footer has no sub-items.'
                : 'This link has sub-items, so it has to stay in the bar itself.',
        ];
    }

    private function menu(): Menu
    {
        /** @var Menu $menu */
        $menu = $this->route('menu');

        return $menu;
    }
}
