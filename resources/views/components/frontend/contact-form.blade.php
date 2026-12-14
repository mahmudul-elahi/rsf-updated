<?php

use App\Actions\Frontend\StoreContactSubmission;
use Illuminate\Contracts\Validation\ValidationRule;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public string $formId = 'contactForm';

    #[Locked]
    public string $title = 'קבלו ייעוץ חינם!';

    #[Locked]
    public string $intro = '';

    #[Locked]
    public string $submitText = 'שלח בקשת התקשרות';

    public string $full_name = '';

    public string $company_name = '';

    public string $email = '';

    public string $phone = '';

    public string $details = '';

    #[Locked]
    public bool $showPrivacyConfirmation = false;

    public ?string $success = null;

    public function requestPrivacyConfirmation(): void
    {
        $this->validate($this->rules());

        $this->showPrivacyConfirmation = true;
    }

    public function cancelPrivacyConfirmation(): void
    {
        $this->showPrivacyConfirmation = false;
    }

    public function send(StoreContactSubmission $submission): void
    {
        abort_unless($this->showPrivacyConfirmation, 403);

        $validated = $this->validate($this->rules());
        $submission->handle($validated);

        $this->reset(['full_name', 'company_name', 'email', 'phone', 'details']);
        $this->showPrivacyConfirmation = false;
        $this->success = 'הודעתך נשלחה בהצלחה!';
    }

    /**
     * @return array<string, array<int, string|ValidationRule>>
     */
    protected function rules(): array
    {
        return StoreContactSubmission::rules();
    }
};
?>

@php($fields = array_keys($this->rules()))

<div class="contact-form-section" dir="rtl">
    @if ($title !== '')
        <h2>{{ $title }}</h2>
    @endif

    @if ($intro !== '')
        <p class="contact-form-intro">{{ $intro }}</p>
    @endif

    @if ($success)
        <div class="alert alert-info mb-4" role="status">{{ $success }}</div>
    @endif

    <form id="{{ $formId }}" method="post" wire:submit="requestPrivacyConfirmation" novalidate>
        <div class="row">
            @foreach ([
                ['full_name', 'שם מלא', 'למשל: ישראל ישראלי', 'text'],
                ['company_name', 'שם החברה', "למשל: טכנולוגיות בע''מ", 'text'],
                ['email', 'אימייל', 'name@example.com', 'email'],
                ['phone', 'טלפון', '050-0000000', 'tel'],
            ] as [$field, $label, $placeholder, $type])
                @continue(! in_array($field, $fields, true))
                <div class="{{ $field === 'phone' && ! in_array('company_name', $fields, true) ? 'col-md-12' : 'col-md-6' }}" wire:key="contact-field-{{ $field }}">
                    <div class="mb-3">
                        <label for="{{ $formId }}_{{ $field }}" class="form-label">{{ $label }}</label>
                        <input type="{{ $type }}" @if (in_array($type, ['email', 'tel'], true)) dir="ltr" @endif class="form-control @error($field) is-invalid @enderror"
                            name="{{ $field }}" wire:model="{{ $field }}" id="{{ $formId }}_{{ $field }}" placeholder="{{ $placeholder }}" required>
                        <div class="invalid-feedback">@error($field){{ $message }}@elseנא למלא שדה זה@enderror</div>
                    </div>
                </div>
            @endforeach

            @if (in_array('details', $fields, true))
            <div class="col-md-12">
                <div class="mb-3">
                    <label for="{{ $formId }}_details" class="form-label">פרטים נוספים</label>
                    <textarea class="form-control @error('details') is-invalid @enderror" wire:model="details"
                        name="details" id="{{ $formId }}_details" placeholder="ספרו לנו עוד על הצורך שלכם..." rows="5" required></textarea>
                    <div class="invalid-feedback">@error('details'){{ $message }}@elseנא להזין פרטים נוספים@enderror</div>
                </div>
            </div>
            @endif

            <div class="col-md-12">
                <div class="mt-3">
                    <button type="submit" class="button button-primary w-100" wire:loading.attr="disabled" wire:target="requestPrivacyConfirmation,send">
                        <span wire:loading.remove wire:target="requestPrivacyConfirmation,send">{{ $submitText }}</span>
                        <span wire:loading wire:target="requestPrivacyConfirmation,send">שולח...</span>
                        <i class="bi bi-send-fill ms-2" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>

    @if ($showPrivacyConfirmation)
        <div class="modal fade contact-popup-modal show d-block" id="{{ $formId }}PrivacyModal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="{{ $formId }}PrivacyTitle" dir="rtl"
            x-data x-trap.noscroll="true" x-on:keydown.escape="$wire.cancelPrivacyConfirmation()" data-lenis-prevent>
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0 pb-1">
                        <h2 class="modal-title" id="{{ $formId }}PrivacyTitle">הגנה על הפרטיות שלך חשובה לנו</h2>
                        <button class="button-close" type="button" wire:click="cancelPrivacyConfirmation" aria-label="סגירה">
                            <img src="{{ asset('frontend/icon/close.svg') }}" width="32" height="32" alt="">
                        </button>
                    </div>
                    <div class="modal-body text-start">
                        <p>אנו ב-RSF Israel AV מכבדים את פרטיותך ופועלים בהתאם לחוק הגנת הפרטיות. הפרטים ישמשו למענה על פנייתך, ליצירת קשר ולמתן שירות.</p>
                        <p>בלחיצה על "אישור והמשך" אני מאשר/ת את מדיניות הפרטיות ואת עיבוד המידע שמסרתי. ניתן לבקש לעיין, לתקן או למחוק את המידע באמצעות פנייה לכתובת <a href="mailto:udi@rsf-israel.com">udi@rsf-israel.com</a>.</p>
                    </div>
                    <div class="modal-footer pb-0 pt-3">
                        <div class="row w-100">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <button type="button" class="button button-outline-primary w-100" wire:click="cancelPrivacyConfirmation">ביטול</button>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="button button-primary w-100" wire:click="send" wire:loading.attr="disabled">אישור והמשך</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
