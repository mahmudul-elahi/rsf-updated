<?php

use App\Actions\Frontend\GuardPublicForm;
use App\Actions\Frontend\StoreHeadsetInquiry;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component
{
    public string $organization_type = '';

    public string $organization_type_other = '';

    public string $use_case = '';

    public string $use_case_other = '';

    public int $quantity = 100;

    public string $priority = '';

    public string $full_name = '';

    public string $company_name = '';

    public string $email = '';

    public string $phone = '';

    public bool $privacy = false;

    public string $leave_empty = '';

    public ?string $success = null;

    public function submit(StoreHeadsetInquiry $submission, GuardPublicForm $guard): void
    {
        $validated = $this->validate([
            'organization_type' => ['required', 'string', Rule::in(StoreHeadsetInquiry::ORGANIZATION_TYPES)],
            'organization_type_other' => ['nullable', 'required_if:organization_type,אחר', 'string', 'max:255'],
            'use_case' => ['required', 'string', Rule::in(StoreHeadsetInquiry::USE_CASES)],
            'use_case_other' => ['nullable', 'required_if:use_case,אחר', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'priority' => ['required', 'string', Rule::in(StoreHeadsetInquiry::PRIORITIES)],
            'full_name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'privacy' => ['accepted'],
        ]);

        $guard->attempt('headsets');

        if (! $guard->isBot($this->leave_empty)) {
            $submission->handle($validated);
        }

        $this->success = 'הבקשה נשלחה בהצלחה! נחזור אליכם עם התאמה והצעת מחיר בהקדם.';
        $this->reset(['organization_type', 'organization_type_other', 'use_case', 'use_case_other', 'priority', 'full_name', 'company_name', 'email', 'phone', 'privacy', 'leave_empty']);
        $this->quantity = 100;
    }
};
?>

<div>
    @if ($success)
        <div class="headset-success" id="headset-questionnaire" role="status">
            <span class="headset-success-icon"><i class="bi bi-check-circle-fill"></i></span>
            <h2>הבקשה נשלחה בהצלחה!</h2>
            <p>{{ $success }}</p>
            <a href="{{ route('headsets.index') }}" class="button button-outline-primary" wire:navigate>שליחת בקשה נוספת</a>
        </div>
    @else
        <div class="headset-form-card" id="headset-questionnaire">
            <div class="headset-form-head">
                <h2>טופס התאמת פתרון</h2>
                <p>כמה שאלות קצרות שיעזרו לנו להתאים לכם בדיוק את מה שאתם צריכים.</p>
            </div>

            @if ($errors->any())
                <div class="alert theme-danger" role="alert">אנא השלימו את כל השדות המסומנים כדי שנוכל לשלוח את הבקשה.</div>
            @endif

            <form method="post" wire:submit="submit" id="headsetForm" novalidate>
                <div class="visually-hidden" aria-hidden="true">
                    <label for="headset_leave_empty">השאירו שדה זה ריק</label>
                    <input type="text" id="headset_leave_empty" name="leave_empty" wire:model="leave_empty" tabindex="-1" autocomplete="off" data-1p-ignore data-lpignore="true" data-bwignore data-form-type="other">
                </div>
                <div class="headset-question @error('organization_type') has-error @enderror" data-group="organization_type">
                    <h3 class="headset-question-title"><span class="headset-question-num">1</span>באיזה סוג ארגון אתם עובדים?</h3>
                    <div class="headset-options">
                        @foreach (StoreHeadsetInquiry::ORGANIZATION_TYPES as $option)
                            <label class="headset-option" wire:key="organization-{{ $loop->index }}">
                                <input type="radio" name="organization_type" wire:model="organization_type" value="{{ $option }}"><span>{{ $option }}</span>
                            </label>
                        @endforeach
                    </div>
                    <input type="text" name="organization_type_other" wire:model="organization_type_other" wire:show="organization_type === 'אחר'" wire:cloak class="form-control headset-other-input" placeholder="פרטו את סוג הארגון" aria-label="פרטו את סוג הארגון">
                    @error('organization_type_other')<div class="fg-danger"><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ $message }}</div>@enderror
                </div>

                <div class="headset-question @error('use_case') has-error @enderror" data-group="use_case">
                    <h3 class="headset-question-title"><span class="headset-question-num">2</span>למה ישמשו האוזניות?</h3>
                    <div class="headset-options">
                        @foreach (StoreHeadsetInquiry::USE_CASES as $option)
                            <label class="headset-option" wire:key="use-case-{{ $loop->index }}">
                                <input type="radio" name="use_case" wire:model="use_case" value="{{ $option }}"><span>{{ $option }}</span>
                            </label>
                        @endforeach
                    </div>
                    <input type="text" name="use_case_other" wire:model="use_case_other" wire:show="use_case === 'אחר'" wire:cloak class="form-control headset-other-input" placeholder="פרטו את השימוש" aria-label="פרטו את השימוש">
                    @error('use_case_other')<div class="fg-danger"><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ $message }}</div>@enderror
                </div>

                <div class="headset-question" data-group="quantity">
                    <h3 class="headset-question-title"><span class="headset-question-num">3</span>כמה אוזניות דרושות?</h3>
                    <div class="headset-quantity" x-data>
                        <div class="headset-quantity-value"><span><bdi dir="ltr" wire:text="quantity >= 5000 ? '5000+' : quantity">{{ $quantity >= 5000 ? '5000+' : $quantity }}</bdi></span><small>אוזניות</small></div>
                        <input type="range" name="quantity" wire:model.number="quantity" min="10" max="5000" step="10" class="headset-slider" aria-label="כמות אוזניות">
                        <div class="headset-slider-scale"><span>10</span><span><bdi dir="ltr">5000+</bdi></span></div>
                        <div class="headset-quick">
                            <button type="button" class="headset-quick-btn" x-bind:class="{ 'is-active': $wire.quantity == 100 }" x-on:click="$wire.quantity = 100">עד 100</button>
                            <button type="button" class="headset-quick-btn" x-bind:class="{ 'is-active': $wire.quantity == 500 }" x-on:click="$wire.quantity = 500"><bdi dir="ltr">100–500</bdi></button>
                            <button type="button" class="headset-quick-btn" x-bind:class="{ 'is-active': $wire.quantity == 2000 }" x-on:click="$wire.quantity = 2000"><bdi dir="ltr">500–2000</bdi></button>
                            <button type="button" class="headset-quick-btn" x-bind:class="{ 'is-active': $wire.quantity == 5000 }" x-on:click="$wire.quantity = 5000">מעל 2000</button>
                        </div>
                    </div>
                    @error('quantity')<div class="fg-danger"><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ $message }}</div>@enderror
                </div>

                <div class="headset-question @error('priority') has-error @enderror" data-group="priority">
                    <h3 class="headset-question-title"><span class="headset-question-num">4</span>מה חשוב לכם?</h3>
                    <div class="headset-options">
                        @foreach (StoreHeadsetInquiry::PRIORITIES as $option)
                            <label class="headset-option" wire:key="priority-{{ $loop->index }}">
                                <input type="radio" name="priority" wire:model="priority" value="{{ $option }}"><span>{{ $option }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="headset-contact">
                    <h3 class="headset-question-title headset-contact-title">פרטי יצירת קשר</h3>
                    <div class="row g-5">
                        @foreach ([['full_name', 'headset_full_name', 'שם', 'למשל: ישראל ישראלי', 'text'], ['company_name', 'headset_company_name', 'ארגון', 'שם הארגון / החברה', 'text'], ['phone', 'headset_phone', 'טלפון', '050-0000000', 'tel'], ['email', 'headset_email', 'אימייל', 'name@example.com', 'email']] as [$field, $id, $label, $placeholder, $type])
                            <div class="md:col-6" wire:key="headset-contact-{{ $field }}">
                                <label for="{{ $id }}" class="form-label">{{ $label }}</label>
                                <input type="{{ $type }}" @if (in_array($type, ['email', 'tel'], true)) dir="ltr" @endif name="{{ $field }}" wire:model="{{ $field }}" id="{{ $id }}" class="form-control @error($field) is-invalid @enderror" placeholder="{{ $placeholder }}">
                                @error($field)<div class="tooltip invalid-tooltip"><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ $message }}</div>@enderror
                            </div>
                        @endforeach
                    </div>
                    <div class="form-field headset-privacy">
                        <input class="check @error('privacy') is-invalid @enderror" type="checkbox" name="privacy" value="1" wire:model="privacy" id="headset_privacy">
                        <label for="headset_privacy">אני מאשר/ת את <a href="{{ route('pages.show_detail', 'פרטיות') }}" target="_blank">מדיניות הפרטיות</a> ואת עיבוד המידע שמסרתי לצורך יצירת קשר ומתן שירות.</label>
                        @error('privacy')<div class="fg-danger"><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ $message }}</div>@enderror
                    </div>
                </div>

                @error('form')<div class="fg-danger mb-5" role="alert"><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ $message }}</div>@enderror

                <button type="submit" class="button button-primary headset-submit" wire:loading.attr="disabled" wire:target="submit">
                    <span wire:loading.remove wire:target="submit">קבלו התאמה והצעת מחיר <i class="bi bi-send-fill ms-3"></i></span>
                    <span wire:loading wire:target="submit">שולח...</span>
                </button>
            </form>
        </div>
    @endif
</div>
