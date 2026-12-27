<?php

namespace App\Http\Requests;

use App\Enums\MenuLocation;
use App\Models\Menu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMenuRequest extends FormRequest
{
    /**
     * The menu the link goes in.
     */
    public function location(): MenuLocation
    {
        return $this->enum('location', MenuLocation::class) ?? MenuLocation::HEADER;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $linkedTable = Menu::LINKED_TYPES[$this->input('type')] ?? null;

        return [
            'location' => ['nullable', Rule::enum(MenuLocation::class)],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', Rule::in(array_keys(Menu::LINK_TYPES))],
            'url' => ['nullable', 'required_if:type,custom', 'string', 'max:255', 'regex:~^(https?://|mailto:|tel:|/|#)~i'],
            'type_id' => array_filter([
                'nullable',
                Rule::requiredIf($linkedTable !== null),
                'integer',
                $linkedTable ? Rule::exists($linkedTable, 'id') : null,
            ]),
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('menus', 'id')->whereNull('parent_id')->where('show_in_header', true),
                Rule::prohibitedIf(fn (): bool => $this->location() === MenuLocation::FOOTER),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Write the text visitors see.',
            'url.required_if' => 'Enter the address this link should open.',
            'url.regex' => 'Start the address with https:// or, for a page of this website, with /.',
            'type_id.required' => 'Choose what this link should open.',
            'type_id.exists' => 'That one was deleted. Choose something else.',
            'parent_id.exists' => 'Sub-items can only go under a link in the top menu.',
            'parent_id.prohibited' => 'The footer has no sub-items.',
        ];
    }

    /**
     * The validated values ready to save, with fields that do not apply to the link type cleared.
     *
     * @return array{name: string, type: string, url: ?string, type_id: ?int, parent_id: ?int}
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
        ];
    }
}
