@php
    $profiles = [
        'lowVision' => ['ראייה ירודה', 'fa-eye-low-vision'],
        'colorBlind' => ['עיוורון צבעים', 'fa-palette'],
        'dyslexia' => ['דיסלקציה', 'fa-book-open'],
        'motor' => ['מוגבלות מוטורית', 'fa-wheelchair'],
        'tremor' => ['רעד ופרקינסון', 'fa-hand'],
        'attention' => ['קשב וריכוז', 'fa-bullseye'],
        'epilepsy' => ['אפילפסיה', 'fa-bolt'],
        'cognitive' => ['קשיי למידה והבנה', 'fa-brain'],
        'senior' => ['הגיל השלישי', 'fa-person-cane'],
    ];

    $options = [
        'contrast' => ['ניגודיות גבוהה', 'fa-circle-half-stroke'],
        'gray' => ['גווני אפור', 'fa-droplet-slash'],
        'links' => ['הדגשת קישורים', 'fa-link'],
        'font' => ['גופן קריא', 'fa-font'],
        'spacing' => ['ריווח טקסט', 'fa-text-width'],
        'guide' => ['סרגל קריאה', 'fa-grip-lines'],
        'cursor' => ['סמן גדול', 'fa-arrow-pointer'],
        'focus' => ['הדגשת מיקוד', 'fa-expand'],
        'motion' => ['עצירת אנימציות', 'fa-circle-pause'],
    ];
@endphp

<div class="a11y-menu" dir="rtl" x-data="accessibilityMenu" x-on:keydown.escape="open = false">
    <button type="button" class="a11y-button" x-ref="button" x-on:click="open = ! open" aria-haspopup="dialog" aria-controls="a11y-panel"
        x-bind:aria-expanded="open" aria-expanded="false" aria-label="תפריט נגישות" title="תפריט נגישות">
        <i class="fa-solid fa-universal-access" aria-hidden="true"></i>
    </button>

    <div class="a11y-panel" id="a11y-panel" role="dialog" aria-labelledby="a11y-title" style="display: none" data-lenis-prevent
        x-show="open" x-trap="open" x-on:click.outside="$refs.button.contains($event.target) || (open = false)">
        <div class="a11y-head">
            <h2 id="a11y-title">תפריט נגישות</h2>
            <button type="button" class="a11y-close" x-on:click="open = false" aria-label="סגירה">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <h3 id="a11y-profiles">התאמה לפי צורך</h3>
        <div class="a11y-grid" role="group" aria-labelledby="a11y-profiles">
            @foreach ($profiles as $profile => [$label, $icon])
                <button type="button" x-on:click="choose('{{ $profile }}')" x-bind:aria-pressed="profile === '{{ $profile }}'" aria-pressed="false">
                    <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                    <span>{{ $label }}</span>
                </button>
            @endforeach
        </div>

        <h3 id="a11y-options">התאמה אישית</h3>
        <div class="a11y-size" role="group" aria-label="גודל התוכן">
            <button type="button" x-on:click="resize(-1)" x-bind:aria-disabled="text === 0" aria-label="הקטנת התוכן"><i class="fa-solid fa-minus" aria-hidden="true"></i></button>
            <span aria-live="polite">גודל התוכן: <bdi x-text="['100%', '110%', '125%', '150%'][text]">100%</bdi></span>
            <button type="button" x-on:click="resize(1)" x-bind:aria-disabled="text === maxText" aria-label="הגדלת התוכן"><i class="fa-solid fa-plus" aria-hidden="true"></i></button>
        </div>
        <div class="a11y-grid" role="group" aria-labelledby="a11y-options">
            @foreach ($options as $option => [$label, $icon])
                <button type="button" x-on:click="toggle('{{ $option }}')" x-bind:aria-pressed="isOn('{{ $option }}')" aria-pressed="false">
                    <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                    <span>{{ $label }}</span>
                </button>
            @endforeach
        </div>

        <div class="a11y-foot">
            <button type="button" x-on:click="reset()" x-bind:aria-disabled="! isChanged">איפוס ההתאמות</button>
            <a href="{{ route('pages.show_detail', 'הצהרת-נגישות') }}">הצהרת נגישות</a>
        </div>
    </div>

    <div class="a11y-guide" aria-hidden="true" style="display: none" x-show="isOn('guide')"
        x-on:pointermove.window="guideTop = $event.clientY" x-bind:style="{ top: guideTop + 'px' }"></div>
</div>
