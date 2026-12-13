<div class="border rounded p-3 mb-3" data-question-row>
    @if ($extendable)
        <div class="d-flex gap-2 mb-2">
            <input type="text" name="faq[{{ $index }}][group]" dir="rtl" list="question-groups" placeholder="Topic" aria-label="Topic"
                class="form-control @error("faq.$index.group") is-invalid @enderror" value="{{ $row['group'] ?? '' }}" data-question-group>
            <button type="button" class="btn btn-sm btn-outline-gray-600" data-question-up aria-label="Move up"><i class="bi bi-arrow-up"></i></button>
            <button type="button" class="btn btn-sm btn-outline-gray-600" data-question-down aria-label="Move down"><i class="bi bi-arrow-down"></i></button>
            <button type="button" class="btn btn-sm btn-outline-danger" data-question-remove aria-label="Remove question"><i class="bi bi-trash"></i></button>
        </div>
    @endif

    <input type="text" name="faq[{{ $index }}][question]" dir="rtl" placeholder="Question" aria-label="Question"
        class="form-control mb-2 @error("faq.$index.question") is-invalid @enderror" value="{{ $row['question'] ?? '' }}" data-question-text>
    @error("faq.$index.question")
        <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
    @enderror

    <textarea name="faq[{{ $index }}][answer]" dir="rtl" rows="3" placeholder="Answer" aria-label="Answer"
        class="form-control @error("faq.$index.answer") is-invalid @enderror">{{ $row['answer'] ?? '' }}</textarea>
    @error("faq.$index.answer")
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
