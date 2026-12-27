<?php

namespace App\Http\Requests;

use App\Enums\MenuLocation;
use App\Models\Menu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ReorderMenuRequest extends FormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'integer', 'distinct', 'exists:menus,id'],
            'items.*.parent_id' => ['nullable', 'integer'],
            'items.*.order' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * The top menu shows two levels, so every sub-item must sit under a top-level item. The footer is a flat list.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $menus = Menu::get(['id', 'parent_id', 'show_in_header', 'show_in_footer'])->keyBy('id');
                $parents = $menus->map(fn (Menu $menu): ?int => $menu->parent_id)->all();

                foreach ($this->input('items') as $item) {
                    $parents[$item['id']] = $item['parent_id'] ?? null;
                }

                foreach ($parents as $id => $parentId) {
                    if ($parentId === null) {
                        continue;
                    }

                    if (! array_key_exists($parentId, $parents) || $parents[$parentId] !== null || (int) $parentId === (int) $id) {
                        $validator->errors()->add('items', 'Menu items can only be nested one level deep.');

                        return;
                    }

                    if ($menus[$id]->location() === MenuLocation::FOOTER || $menus[$parentId]->location() === MenuLocation::FOOTER) {
                        $validator->errors()->add('items', 'The footer has no sub-items.');

                        return;
                    }
                }
            },
        ];
    }
}
