<?php

use App\Actions\Frontend\GuardPublicForm;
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

    public string $leave_empty = '';

    #[Locked]
    public bool $showPrivacyConfirmation = false;

    public ?string $success = null;

    public function requestPrivacyConfirmation(GuardPublicForm $guard): void
    {
        $this->validate($this->rules());
        $guard->ensureNotTooMany('contact');

        $this->showPrivacyConfirmation = true;
    }

    public function cancelPrivacyConfirmation(): void
    {
        $this->showPrivacyConfirmation = false;
    }

    public function send(StoreContactSubmission $submission, GuardPublicForm $guard): void
    {
        abort_unless($this->showPrivacyConfirmation, 403);

        $validated = $this->validate($this->rules());
        $this->showPrivacyConfirmation = false;
        $guard->attempt('contact');

        if (! $guard->isBot($this->leave_empty)) {
            $submission->handle($validated);
        }

        $this->reset(['full_name', 'company_name', 'email', 'phone', 'details', 'leave_empty']);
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

    /**
     * This form asks for the visitor's site; the other forms use the same field for a company.
     *
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return ['company_name' => 'שם האתר'];
    }
};
?>

@php($fields = array_keys($this->rules()))
@php($inputs = array_diff($fields, ['details']))
{{-- The fields sit in pairs; one left over takes the whole row --}}
@php($fullWidthField = count($inputs) % 2 === 1 ? end($inputs) : null)
@php($privacyEmail = (\App\View\SiteSettings::all()['contact_email'] ?? null) ?: 'udi@rsf-israel.com')

<div class="contact-form-section" dir="rtl">
    @if ($title !== '')
        <h2>{{ $title }}</h2>
    @endif

    @if ($intro !== '')
        <p class="contact-form-intro">{{ $intro }}</p>
    @endif

    @if ($success)
        <div class="alert theme-info mb-7" role="status">{{ $success }}</div>
    @endif

    @error('form')
        <div class="alert theme-danger mb-7" role="alert">{{ $message }}</div>
    @enderror

    <form id="{{ $formId }}" method="post" wire:submit="requestPrivacyConfirmation" novalidate>
        <div class="visually-hidden" aria-hidden="true">
            <label for="{{ $formId }}_leave_empty">השאירו שדה זה ריק</label>
            <input type="text" id="{{ $formId }}_leave_empty" name="leave_empty" wire:model="leave_empty" tabindex="-1" autocomplete="off" data-1p-ignore data-lpignore="true" data-bwignore data-form-type="other">
        </div>
        <div class="row">
            @foreach ([
                ['full_name', 'שם מלא', 'למשל: ישראל ישראלי', 'text'],
                ['phone', 'טלפון', '050-0000000', 'tel'],
                ['company_name', 'שם האתר', 'למשל: מוזיאון העיר', 'text'],
                ['email', 'אימייל', 'name@example.com', 'email'],
            ] as [$field, $label, $placeholder, $type])
                @continue(! in_array($field, $fields, true))
                <div class="{{ $field === $fullWidthField ? 'md:col-12' : 'md:col-6' }}" wire:key="contact-field-{{ $field }}">
                    <div class="mb-5">
                        <label for="{{ $formId }}_{{ $field }}" class="form-label">{{ $label }}</label>
                        <input type="{{ $type }}" @if (in_array($type, ['email', 'tel'], true)) dir="ltr" @endif class="form-control @error($field) is-invalid @enderror"
                            name="{{ $field }}" wire:model="{{ $field }}" id="{{ $formId }}_{{ $field }}" placeholder="{{ $placeholder }}" required>
                        <div class="tooltip invalid-tooltip"><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> @error($field){{ $message }}@elseנא למלא שדה זה@enderror</div>
                    </div>
                </div>
            @endforeach

            @if (in_array('details', $fields, true))
            <div class="md:col-12">
                <div class="mb-5">
                    <label for="{{ $formId }}_details" class="form-label">פרטים נוספים</label>
                    <textarea class="form-control @error('details') is-invalid @enderror" wire:model="details"
                        name="details" id="{{ $formId }}_details" placeholder="ספרו לנו עוד על הצורך שלכם..." rows="5" required></textarea>
                    <div class="tooltip invalid-tooltip"><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> @error('details'){{ $message }}@elseנא להזין פרטים נוספים@enderror</div>
                </div>
            </div>
            @endif

            <div class="md:col-12">
                <div class="mt-5">
                    <button type="submit" class="button button-primary w-100" wire:loading.attr="disabled" wire:target="requestPrivacyConfirmation,send">
                        <span wire:loading.remove wire:target="requestPrivacyConfirmation,send">{{ $submitText }}</span>
                        <span wire:loading wire:target="requestPrivacyConfirmation,send">שולח...</span>
                        <i class="bi bi-send-fill ms-3" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>

    @if ($showPrivacyConfirmation)
        <dialog class="dialog dialog-lg dialog-scrollable contact-popup-modal" id="{{ $formId }}PrivacyModal" aria-labelledby="{{ $formId }}PrivacyTitle" dir="rtl"
            x-data x-init="$el.showModal()" x-trap.noscroll="true" x-on:cancel.prevent="$wire.cancelPrivacyConfirmation()" data-lenis-prevent>
            <div class="dialog-header border-0 pb-1">
                <h2 class="dialog-title" id="{{ $formId }}PrivacyTitle">הגנה על הפרטיות שלך חשובה לנו</h2>
                <button class="button-close" type="button" wire:click="cancelPrivacyConfirmation" aria-label="סגירה">
                    <img loading="lazy" src="{{ asset('frontend/icon/close.svg') }}" width="32" height="32" alt="">
                </button>
            </div>
            <div class="dialog-body text-start">
                <p>אנו ב-RSF Israel AV מכבדים את פרטיותך ופועלים בהתאם לחוק הגנת הפרטיות. הפרטים ישמשו למענה על פנייתך, ליצירת קשר ולמתן שירות.</p>
                <p>בלחיצה על "אישור והמשך" אני מאשר/ת את מדיניות הפרטיות ואת עיבוד המידע שמסרתי. ניתן לבקש לעיין, לתקן או למחוק את המידע באמצעות פנייה לכתובת <x-frontend.email-link :address="$privacyEmail" />.</p>
            </div>
            <div class="dialog-footer pb-0 pt-5">
                <div class="row w-100">
                    <div class="md:col-6 mb-3 md:mb-0">
                        <button type="button" class="button button-outline-primary w-100" wire:click="cancelPrivacyConfirmation">ביטול</button>
                    </div>
                    <div class="md:col-6">
                        <button type="button" class="button button-primary w-100" wire:click="send" wire:loading.attr="disabled">אישור והמשך</button>
                    </div>
                </div>
            </div>
        </dialog>
    @endif
</div>
