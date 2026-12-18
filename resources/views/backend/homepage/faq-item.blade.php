{{-- One question in the homepage's questions list. $index is a number, or __INDEX__ in the template that adds new ones. --}}
<div class="hp-item" data-hp-item>
    <span class="hp-item-number" aria-hidden="true">{{ $number }}</span>
    <button type="button" class="hp-item-remove" data-hp-remove aria-label="Remove this question"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
    <label class="form-label" for="faq-{{ $index }}-question">Question</label>
    <input type="text" name="faq[{{ $index }}][question]" id="faq-{{ $index }}-question" dir="rtl" class="form-control mb-2 @error("faq.$index.question") is-invalid @enderror" value="{{ $row['question'] ?? '' }}">
    <label class="form-label" for="faq-{{ $index }}-answer">Answer</label>
    <textarea name="faq[{{ $index }}][answer]" id="faq-{{ $index }}-answer" dir="rtl" rows="3" class="form-control @error("faq.$index.answer") is-invalid @enderror">{{ $row['answer'] ?? '' }}</textarea>
</div>
