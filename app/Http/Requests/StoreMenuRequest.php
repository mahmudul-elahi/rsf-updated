<?php

namespace App\Http\Requests;

use App\Models\Menu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $linkedTable = Menu::LINKED_TYPES[$this->input('type')] ?? null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', Rule::in(array_keys(Menu::LINK_TYPES))],
            'url' => ['nullable', 'required_if:type,custom', 'string', 'max:255'],
            'type_id' => array_filter([
                'nullable',
                Rule::requiredIf($linkedTable !== null),
                'integer',
                $linkedTable ? Rule::exists($linkedTable, 'id') : null,
            ]),
            'parent_id' => ['nullable', 'integer', Rule::exists('menus', 'id')->whereNull('parent_id')],
            'is_active' => ['nullable', 'boolean'],
            'show_in_header' => ['nullable', 'boolean'],
            'show_in_footer' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'url.required_if' => 'Enter the address this custom link should open.',
            'type_id.required' => 'Choose what this item should link to.',
            'parent_id.exists' => 'Sub-items can only go under a top-level item.',
        ];
    }

    /**
     * The validated values ready to save, with fields that do not apply to the link type cleared.
     *
     * @return array{name: string, type: string, url: ?string, type_id: ?int, parent_id: ?int, is_active: bool, show_in_header: bool, show_in_footer: bool}
     */
    public function menuData(): array
    {
        $type = $this->validated('type');

        return [
            'name' => $this->validated('name'),
            'type' => $type,
            'url' => $type === 'custom' ? $this->validated('url') : null,
            'type_id' => isset(Menu::LINKED_TYPES[$type]) ? (int) $this->validated('type_id') : null,
            'parent_id' => $this->validated('parent_id') ? (int) $this->validated('parent_id') : null,
            'is_active' => $this->boolean('is_active'),
            'show_in_header' => $this->boolean('show_in_header'),
            'show_in_footer' => $this->boolean('show_in_footer'),
        ];
    }
}
