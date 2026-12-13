<?php

use App\Actions\Frontend\StoreContactSubmission;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    public string $formId = 'contactForm';

    public string $modalId = 'contactPrivacyModal';

    public string $dir = 'rtl';

    public string $title = 'קבלו ייעוץ חינם!';

    public string $intro = '';

    public string $submitText = 'שלח בקשת התקשרות';

    public string $fullNameLabel = 'שם מלא';

    public string $fullNamePlaceholder = 'למשל: ישראל ישראלי';

    public string $companyLabel = 'שם החברה';

    public string $companyPlaceholder = "למשל: טכנולוגיות בע''מ";

    public string $emailLabel = 'אימייל';

    public string $emailPlaceholder = 'name@example.com';

    public string $phoneLabel = 'טלפון';

    public string $phonePlaceholder = '050-0000000';

    public string $detailsLabel = 'פרטים נוספים';

    public string $detailsPlaceholder = 'ספרו לנו עוד על הצורך שלכם...';

    public string $full_name = '';

    public string $company_name = '';

    public string $email = '';

    public string $phone = '';

    public string $details = '';

    #[Locked]
    public bool $showPrivacyConfirmation = false;

    public ?string $success = null;

    public function mount(
        string $formId = 'contactForm',
        string $modalId = 'contactPrivacyModal',
        string $dir = 'rtl',
        string $title = 'קבלו ייעוץ חינם!',
        string $intro = '',
        string $submitText = 'שלח בקשת התקשרות',
        string $fullNameLabel = 'שם מלא',
        string $fullNamePlaceholder = 'למשל: ישראל ישראלי',
        string $companyLabel = 'שם החברה',
        string $companyPlaceholder = "למשל: טכנולוגיות בע''מ",
        string $emailLabel = 'אימייל',
        string $emailPlaceholder = 'name@example.com',
        string $phoneLabel = 'טלפון',
        string $phonePlaceholder = '050-0000000',
        string $detailsLabel = 'פרטים נוספים',
        string $detailsPlaceholder = 'ספרו לנו עוד על הצורך שלכם...',
    ): void {
        $this->formId = $formId;
        $this->modalId = $modalId;
        $this->dir = $dir;
        $this->title = $title;
        $this->intro = $intro;
        $this->submitText = $submitText;
        $this->fullNameLabel = $fullNameLabel;
        $this->fullNamePlaceholder = $fullNamePlaceholder;
        $this->companyLabel = $companyLabel;
        $this->companyPlaceholder = $companyPlaceholder;
        $this->emailLabel = $emailLabel;
        $this->emailPlaceholder = $emailPlaceholder;
        $this->phoneLabel = $phoneLabel;
        $this->phonePlaceholder = $phonePlaceholder;
        $this->detailsLabel = $detailsLabel;
        $this->detailsPlaceholder = $detailsPlaceholder;
    }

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
     * @return array<string, array<int, string|\Illuminate\Contracts\Validation\ValidationRule>>
     */
    protected function rules(): array
    {
        return StoreContactSubmission::rules();
    }
};
?>

@php($fields = array_keys($this->rules()))

<div class="contact-form-section" dir="{{ $dir }}">
    <h2>{{ $title }}</h2>

    @if ($intro !== '')
        <p class="contact-form-intro">{{ $intro }}</p>
    @endif

    @if ($success)
        <div class="alert alert-info mb-4" role="status">{{ $success }}</div>
    @endif

    <form id="{{ $formId }}" action="{{ route('contact.store') }}" method="post" wire:submit="requestPrivacyConfirmation" novalidate>
        @csrf
        <div class="row">
            @foreach ([
                ['full_name', $fullNameLabel, $fullNamePlaceholder, 'text'],
                ['company_name', $companyLabel, $companyPlaceholder, 'text'],
                ['email', $emailLabel, $emailPlaceholder, 'email'],
                ['phone', $phoneLabel, $phonePlaceholder, 'tel'],
            ] as [$field, $label, $placeholder, $type])
                @continue(! in_array($field, $fields, true))
                <div class="{{ $field === 'phone' && ! in_array('company_name', $fields, true) ? 'col-md-12' : 'col-md-6' }}" wire:key="contact-field-{{ $field }}">
                    <div class="mb-3">
                        <label for="{{ $formId }}_{{ $field }}" class="form-label">{{ $label }}</label>
                        <input type="{{ $type }}" @if (in_array($type, ['email', 'tel'], true)) dir="ltr" @endif class="form-control @error($field) is-invalid @enderror"
                            name="{{ $field }}" wire:model="{{ $field }}" id="{{ $formId }}_{{ $field }}" placeholder="{{ $placeholder }}" required>
                        <div class="invalid-feedback">@error($field){{ $message }}@else{{ $dir === 'rtl' ? 'נא למלא שדה זה' : 'Please complete this field.' }}@enderror</div>
                    </div>
                </div>
            @endforeach

            @if (in_array('details', $fields, true))
            <div class="col-md-12">
                <div class="mb-3">
                    <label for="{{ $formId }}_details" class="form-label">{{ $detailsLabel }}</label>
                    <textarea class="form-control @error('details') is-invalid @enderror" wire:model="details"
                        name="details" id="{{ $formId }}_details" placeholder="{{ $detailsPlaceholder }}" rows="5" required></textarea>
                    <div class="invalid-feedback">@error('details'){{ $message }}@else{{ $dir === 'rtl' ? 'נא להזין פרטים נוספים' : 'Please enter some details.' }}@enderror</div>
                </div>
            </div>
            @endif

            <div class="col-md-12">
                <div class="mt-3">
                    <button type="submit" class="button button-primary w-100" wire:loading.attr="disabled" wire:target="requestPrivacyConfirmation,send">
                        <span wire:loading.remove wire:target="requestPrivacyConfirmation,send">{{ $submitText }}</span>
                        <span wire:loading wire:target="requestPrivacyConfirmation,send">שולח...</span>
                        @if ($dir === 'rtl')<i class="bi bi-send-fill ms-2"></i>@endif
                    </button>
                </div>
            </div>
        </div>
    </form>

    @if ($showPrivacyConfirmation)
        <div class="modal fade contact-popup-modal show d-block" id="{{ $modalId }}" tabindex="-1" role="dialog" aria-modal="true" dir="{{ $dir }}">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0 pb-1">
                        <h2 class="modal-title">{{ $dir === 'rtl' ? 'הגנה על הפרטיות שלך חשובה לנו' : 'Your privacy matters to us' }}</h2>
                        <button class="button-close" type="button" wire:click="cancelPrivacyConfirmation" aria-label="{{ $dir === 'rtl' ? 'סגירה' : 'Close' }}">
                            <img src="{{ asset('frontend/icon/close.svg') }}" width="32" height="32" alt="">
                        </button>
                    </div>
                    <div class="modal-body text-start">
                        @if ($dir === 'rtl')
                            <p>אנו ב-RSF Israel AV מכבדים את פרטיותך ופועלים בהתאם לחוק הגנת הפרטיות. הפרטים ישמשו למענה על פנייתך, ליצירת קשר ולמתן שירות.</p>
                            <p>בלחיצה על "אישור והמשך" אני מאשר/ת את מדיניות הפרטיות ואת עיבוד המידע שמסרתי. ניתן לבקש לעיין, לתקן או למחוק את המידע באמצעות פנייה לכתובת <a href="mailto:udi@rsf-israel.com">udi@rsf-israel.com</a>.</p>
                        @else
                            <p>At RSF Israel AV, we respect your privacy. Your details will be used to respond to your inquiry and provide service.</p>
                            <p>By clicking "Agree and Continue", you accept our privacy terms and the processing of your personal data. You may request access, correction, or deletion by contacting <a href="mailto:udi@rsf-israel.com">udi@rsf-israel.com</a>.</p>
                        @endif
                    </div>
                    <div class="modal-footer pb-0 pt-3">
                        <div class="row w-100">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <button type="button" class="button button-outline-primary w-100" wire:click="cancelPrivacyConfirmation">{{ $dir === 'rtl' ? 'ביטול' : 'Cancel' }}</button>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="button button-primary w-100" wire:click="send" wire:loading.attr="disabled">{{ $dir === 'rtl' ? 'אישור והמשך' : 'Agree and Continue' }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
