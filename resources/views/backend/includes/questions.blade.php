{{--
    Question and answer rows. Fixed rows by default; with $extendable, rows can be added,
    moved, and removed, and each row has a topic.
--}}
@php
    $extendable ??= false;
    $rows = array_values(old('faq', $items ?? []) ?: []);
    $rows = $extendable ? $rows : array_pad($rows, 3, []);
@endphp

<fieldset class="mb-3" id="questions">
    <legend class="form-label fs-6">Questions and answers</legend>
    <p class="form-text text-muted mt-0">{{ $hint }}</p>
    <input type="hidden" name="faq" value="">

    @error('faq')
        <div class="text-danger mb-2">{{ $message }}</div>
    @enderror

    <div data-question-rows>
        @foreach ($rows as $index => $row)
            @include('backend.includes.question-row')
        @endforeach
    </div>

    @if ($extendable)
        <datalist id="question-groups">
            @foreach (collect($rows)->pluck('group')->filter()->unique() as $group)
                <option value="{{ $group }}"></option>
            @endforeach
        </datalist>

        <template data-question-template>
            @include('backend.includes.question-row', ['index' => '__INDEX__', 'row' => []])
        </template>

        <button type="button" class="btn btn-sm btn-gray-800" data-question-add>
            <i class="bi bi-plus-lg me-1"></i>
            Add question
        </button>
    @endif
</fieldset>

@if ($extendable)
    @push('scripts')
        <script>
            (() => {
                const questions = document.getElementById('questions');
                const rows = questions.querySelector('[data-question-rows]');
                const template = questions.querySelector('[data-question-template]');
                let nextIndex = rows.children.length;

                // The order of the fields is the saved order, so moving a row needs no renumbering.
                questions.addEventListener('click', (event) => {
                    const button = event.target.closest('button');
                    const row = button?.closest('[data-question-row]');

                    if (button?.matches('[data-question-add]')) {
                        const group = rows.lastElementChild?.querySelector('[data-question-group]')?.value ?? '';
                        rows.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', nextIndex++));
                        rows.lastElementChild.querySelector('[data-question-group]').value = group;
                        rows.lastElementChild.querySelector('[data-question-text]').focus();
                    } else if (button?.matches('[data-question-remove]')) {
                        row.remove();
                    } else if (button?.matches('[data-question-up]')) {
                        row.previousElementSibling?.before(row);
                        button.focus();
                    } else if (button?.matches('[data-question-down]')) {
                        row.nextElementSibling?.after(row);
                        button.focus();
                    }
                });

                const type = document.getElementById('schema_type');
                // The About page shows no questions, and only a page of questions divides them by topic.
                const toggle = () => {
                    questions.hidden = type.value === '{{ \App\Enums\PageSchemaType::ABOUT->value }}';
                    questions.classList.toggle('admin-questions-plain', type.value !== '{{ \App\Enums\PageSchemaType::FAQ->value }}');
                };
                type.addEventListener('change', toggle);
                toggle();
            })();
        </script>
    @endpush
@endif
