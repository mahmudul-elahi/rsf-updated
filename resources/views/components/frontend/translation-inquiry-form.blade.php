<?php

use App\Actions\Frontend\GuardPublicForm;
use App\Actions\Frontend\StoreTranslationInquiry;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component
{
    public string $full_name = '';

    public string $company_name = '';

    public string $email = '';

    public string $phone = '';

    public string $need_type = StoreTranslationInquiry::NEED_TYPES[0];

    public string $message = '';

    public string $leave_empty = '';

    public ?string $success = null;

    public function resetForm(): void
    {
        $this->success = null;
    }

    public function submit(StoreTranslationInquiry $submission, GuardPublicForm $guard): void
    {
        $validated = $this->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'need_type' => ['required', 'string', Rule::in(StoreTranslationInquiry::NEED_TYPES)],
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        $guard->attempt('translate');

        if (! $guard->isBot($this->leave_empty)) {
            $submission->handle($validated);
        }

        $this->success = 'הבקשה נשלחה בהצלחה! נחזור אליכם עם פרטים והצעת מחיר בהקדם.';
        $this->reset(['full_name', 'company_name', 'email', 'phone', 'message', 'leave_empty']);
        $this->need_type = StoreTranslationInquiry::NEED_TYPES[0];
    }
};
?>

<div>
    @if ($success)
        <div class="lead-success" role="status">
            <span class="lead-success-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
            <h2>הבקשה נשלחה!</h2>
            <p>{{ $success }}</p>
            <button type="button" class="btn btn-ghost" wire:click="resetForm">שליחת בקשה נוספת</button>
        </div>
    @else
        <form method="post" wire:submit="submit" id="leadForm" class="lead-form" novalidate>
            <div class="visually-hidden" aria-hidden="true">
                <label for="translate_leave_empty">השאירו שדה זה ריק</label>
                <input type="text" id="translate_leave_empty" name="leave_empty" wire:model="leave_empty" tabindex="-1" autocomplete="off" data-1p-ignore data-lpignore="true" data-bwignore data-form-type="other">
            </div>
            @if ($errors->any())
                <div class="form-alert" role="alert">אנא השלימו את כל השדות המסומנים כדי שנוכל לשלוח את הבקשה.</div>
            @endif

            <div class="field">
                <label for="translate_full_name">שם מלא</label>
                <input type="text" id="translate_full_name" name="full_name" wire:model="full_name" required class="@error('full_name') is-invalid @enderror">
                @error('full_name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="translate_company_name">חברה / ארגון</label>
                <input type="text" id="translate_company_name" name="company_name" wire:model="company_name" class="@error('company_name') is-invalid @enderror">
                @error('company_name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="translate_email">אימייל</label>
                <input type="email" dir="ltr" id="translate_email" name="email" wire:model="email" required class="@error('email') is-invalid @enderror">
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="translate_phone">טלפון</label>
                <input type="tel" dir="ltr" id="translate_phone" name="phone" wire:model="phone" required class="@error('phone') is-invalid @enderror">
                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="translate_need_type">סוג הצורך</label>
                <select id="translate_need_type" name="need_type" wire:model="need_type" required class="@error('need_type') is-invalid @enderror">
                    @foreach (StoreTranslationInquiry::NEED_TYPES as $needType)
                        <option value="{{ $needType }}" wire:key="need-type-{{ $loop->index }}">{{ $needType }}</option>
                    @endforeach
                </select>
                @error('need_type')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="translate_message">פרטים נוספים (אופציונלי)</label>
                <textarea id="translate_message" name="message" wire:model="message" placeholder="מספר משתתפים, שפות נדרשות, תאריך משוער..." class="@error('message') is-invalid @enderror"></textarea>
                @error('message')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            @error('form')<p class="field-error" role="alert">{{ $message }}</p>@enderror
            <button type="submit" class="submit-btn" wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove wire:target="submit">שליחת בקשה</span><span wire:loading wire:target="submit">שולח...</span>
            </button>
            <p class="form-note">נחזור אליכם בתוך יום עסקים אחד</p>
        </form>
    @endif
</div>
