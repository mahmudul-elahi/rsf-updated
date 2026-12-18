{{-- One reason in the homepage's "Why work with us" list. $index is a number, or __INDEX__ in the template that adds new ones. --}}
<div class="hp-item" data-hp-item>
    <span class="hp-item-number" aria-hidden="true">{{ $number }}</span>
    <button type="button" class="hp-item-remove" data-hp-remove aria-label="Remove this reason"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
    <label class="form-label" for="advantage-{{ $index }}-title">Title</label>
    <input type="text" name="advantages[{{ $index }}][title]" id="advantage-{{ $index }}-title" dir="rtl" class="form-control mb-2 @error("advantages.$index.title") is-invalid @enderror" value="{{ $row['title'] ?? '' }}">
    <label class="form-label" for="advantage-{{ $index }}-text">Text</label>
    <textarea name="advantages[{{ $index }}][text]" id="advantage-{{ $index }}-text" dir="rtl" rows="2" class="form-control @error("advantages.$index.text") is-invalid @enderror">{{ $row['text'] ?? '' }}</textarea>
</div>
