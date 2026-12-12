@php
    $siteName = $settings['site_name'] ?? 'RSF Israel';
    $logoPath = filled($settings['site_logo'] ?? null) ? $settings['site_logo'] : 'frontend/img/logo.png';
    $faviconPath = $settings['site_favicon'] ?? null;
    $contactEmail = $settings['contact_email'] ?? config('mail.from.address');
    $contactPhone = $settings['contact_phone'] ?? '';
    $phoneHref = $contactPhone ? 'tel:' . preg_replace('/[^0-9+]/', '', $contactPhone) : null;
    $whatsappNumber = $settings['whatsapp_number'] ?? $contactPhone;
    $whatsappDigits = preg_replace('/\D+/', '', $whatsappNumber ?? '');
    $whatsappText = rawurlencode('שלום, אשמח לפרטים על תרגום סימולטני');
    $whatsappHref = $whatsappDigits ? "https://wa.me/{$whatsappDigits}?text={$whatsappText}" : null;
    $homeHost = parse_url(url('/'), PHP_URL_HOST) ?: url('/');
    $socialLinks = array_filter([
        'facebook' => $settings['facebook_url'] ?? null,
        'instagram' => $settings['instagram_url'] ?? null,
        'linkedin' => $settings['linkedin_url'] ?? null,
        'twitter' => $settings['twitter_url'] ?? null,
    ]);
@endphp

<!DOCTYPE html>
<html lang="he" dir="rtl">

<head>
    @include('frontend.layouts.analytics')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>תרגום סימולטני בזמן אמת לאירועים ולחברות | {{ $siteName }}</title>
    <meta name="description"
        content="פתרון תרגום סימולטני AI בעברית, מותאם לישראל - לכנסים, אירועי חברה והדרכות פנימיות. ללא מתורגמנים, ללא אפליקציות.">
    <link rel="canonical" href="{{ url()->current() }}">
    @if (!empty($faviconPath))
        <link rel="icon" type="image/x-icon" href="{{ asset($faviconPath) }}">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:title" content="תרגום סימולטני בזמן אמת | {{ $siteName }}">
    <meta property="og:description"
        content="תרגום סימולטני מבוסס AI לכנסים, אירועי חברה והדרכות פנימיות - ביותר מ-35 שפות, בזמן אמת.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($logoPath) }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="תרגום סימולטני בזמן אמת | {{ $siteName }}">
    <meta name="twitter:description"
        content="תרגום סימולטני מבוסס AI לכנסים, אירועי חברה והדרכות פנימיות - ביותר מ-35 שפות, בזמן אמת.">
    <meta name="twitter:image" content="{{ asset($logoPath) }}">
    <meta property="og:locale" content="he_IL">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta name="keywords"
        content="תרגום סימולטני, תרגום בזמן אמת, תרגום AI, כנסים, אירועי חברה, הדרכות, Nubart Translate, RSF">
    <meta name="robots" content="index, follow">
    <meta name="author" content="{{ $siteName }}">
    <meta name="theme-color" content="#164778">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Frank+Ruhl+Libre:wght@500;700;900&family=Heebo:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/icon/fontawesome-free-7.2.0-web/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/translate-landing.css') }}">
</head>

<body class="translate-landing">

    <nav class="nav">
        <div class="nav-inner">
            <a class="logo" href="{{ url('/') }}" aria-label="{{ $siteName }}" wire:navigate>
                <img src="{{ asset($logoPath) }}" alt="{{ $siteName }}">
            </a>
            <a href="#lead" class="nav-cta">בקשת הצעת מחיר</a>
        </div>
    </nav>

    <header class="hero">
        <div class="wrap">
            <span class="eyebrow"><span class="dot"></span> המפיץ הרשמי של Nubart TRANSLATE בישראל</span>
            <h1>הדובר מדבר בעברית.<br>הקהל שומע <em>בשפה שלו</em>.<br>בלי דיליי, בלי מתורגמן.</h1>
            תרגום סימולטני מבוסס AI לכנסים, אירועי חברה והדרכות פנימיות — ביותר מ-35 שפות, בזמן אמת, ישירות לנייד של כל משתתף. תמיכה מקומית בעברית .

            <div class="caption-rig" aria-hidden="true">
                <div class="caption-row">
                    <span class="caption-tag">HE</span>
                    <span class="caption-text">היום נציג את תוצאות הרבעון ואת התוכנית לשנה הקרובה</span>
                </div>
                <div class="caption-row">
                    <span class="caption-tag">EN</span>
                    <span class="caption-text" style="direction:ltr; text-align:left;">Today we'll present our quarterly results and the plan for next year</span>
                </div>
                <div class="caption-row">
                    <span class="caption-tag">AR</span>
                    <span class="caption-text">اليوم سنقدم نتائج الربع وخطة العام القادم</span>
                </div>
                <div class="caption-row">
                    <span class="caption-tag">RU</span>
                    <span class="caption-text" style="direction:ltr; text-align:left;">Сегодня мы представим итоги квартала и план на следующий год</span>
                </div>
                <div class="caption-foot">
                    <span>עיכוב ממוצע <b>~1 שניה</b></span>
                    <span><b>35+</b> שפות נתמכות</span>
                    <span>ללא הגבלת מאזינים</span>
                </div>
            </div>

            <div class="hero-ctas">
                <a href="#lead" class="btn btn-primary">קבלו הצעת מחיר</a>
                @if ($whatsappHref)
                    <a href="{{ $whatsappHref }}" class="btn btn-ghost"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> דברו איתנו בוואטסאפ</a>
                @endif
            </div>
        </div>
    </header>

    <section class="proof">
        <div class="wrap">
            <div class="proof-head">
                <span class="tag">מהשטח · אירועים שליווינו</span>
            </div>
            <div class="proof-grid">
                <div class="proof-card tall">
                    <img src="{{ asset('frontend/img/landing/translate-proof.jpg') }}"
                        alt="קהל באולם כנסים במהלך אירוע מקצועי" loading="lazy">
                </div>
                <div class="proof-pair">
                    <div class="proof-card">
                        <img src="{{ asset('frontend/img/landing/44.jpeg') }}" alt="פתרונות אודיו לאירועים" loading="lazy">
                    </div>
                    <div class="proof-card">
                        <img src="{{ asset('frontend/img/landing/45.jpeg') }}" alt="מערכת מולטימדיה לאירועים" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="audience">
        <div class="wrap">
            <div class="section-head">
                <span class="tag">למי זה מתאים</span>
                <h2>שני סוגי אירועים. פתרון אחד.</h2>
            </div>
            <div class="aud-grid">
                <div class="aud-card">
                    <span class="num">01 / אירועים וכנסים</span>
                    <h3>כנס, ועידה או אירוע עם משתתפים בינלאומיים</h3>
                    <p>קהל מגיע ממדינות שונות, והמרצה בוחר את השפה שנוח לו להרצות בה — מתוך 35+ השפות הנתמכות — וכל אחד מהקהל שומע בשפה שלו, דרך הנייד שלו, בלי אוזניות ובלי תיאום עם מתורגמנים.</p>
                    <ul>
                        <li>כנסים ואירועי השקה</li>
                        <li>אירועי חברה עם אורחים מחו"ל</li>
                        <li>אירועים ציבוריים וירידים</li>
                    </ul>
                </div>
                <div class="aud-card">
                    <span class="num">02 / פעילות פנימית בחברה</span>
                    <h3>הדרכת עובדים, אנשי מכירות או צוותים רב-לשוניים</h3>
                    <p>צוות מכירות, מפעל או חברה עם עובדים שלא דוברים את אותה שפה? הדרכות בטיחות, אונבורדינג והכשרות מועברות בזמן אמת לכל שפה שצריך, בלי לתרגם מצגות מראש.</p>
                    <ul>
                        <li>הדרכות אנשי מכירות ושירות</li>
                        <li>הכשרות בטיחות בעבודה</li>
                        <li>ישיבות צוות רב-לשוניות</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="how">
        <div class="wrap">
            <div class="section-head">
                <span class="tag">איך זה עובד</span>
                <h2>שלוש דקות הקמה. אפס התקנות.</h2>
            </div>
            <div class="steps">
                <div class="step">
                    <span class="step-n">01</span>
                    <h4>סורקים קוד QR</h4>
                    <p>כל משתתף סורק קוד אחד משלט, באנר או מהחומרים שקיבל — בלי להוריד אפליקציה.</p>
                </div>
                <div class="step">
                    <span class="step-n">02</span>
                    <h4>בוחרים שפה</h4>
                    <p>כל אחד בוחר את השפה שלו, וזה נשאר אישי וגמיש לכל אורך האירוע — אפשר להחליף בכל שלב.</p>
                </div>
                <div class="step">
                    <span class="step-n">03</span>
                    <h4>הדובר מדבר, כולם מבינים</h4>
                    <p>תרגום חי בטקסט ובשמע, בעיכוב של כשנייה אחת בלבד, בלי תלות במתורגמן אנושי.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="why">
        <div class="wrap">
            <div class="section-head">
                <span class="tag">למה דרכנו ולא ישירות</span>
                <h2>{{ $siteName }} הוא הגורם המקומי בישראל</h2>
            </div>
            <div class="why-grid">
                <p>
                    Nubart TRANSLATE היא טכנולוגיה אירופית — אבל ההטמעה, התמיכה והתמחור בישראל עוברים דרכנו. כ-17 שנה אנחנו מספקים פתרונות אודיו ומולטימדיה לאתרי מורשת, מוזיאונים ומרכזי מבקרים בישראל, ומנוסים בייצוג ומתן שירות מקומי בארץ, המבוסס על טכנולוגיות של חברות מובילות בעולם — ולא תמיכה גלובלית בשפה זרה.
                </p>
                <div class="facts">
                    <div class="fact">
                        <div class="f-num">17+ שנה</div>
                        <div class="f-label">ניסיון בפתרונות אודיו ומולטימדיה בישראל</div>
                    </div>
                    <div class="fact">
                        <div class="f-num">₪</div>
                        <div class="f-label">הצעת מחיר ותשלום בשקלים, לא הערכה באירו</div>
                    </div>
                    <div class="fact">
                        <div class="f-num">תמיכה אישית</div>
                        <div class="f-label">ליווי בעברית לפני ואחרי האירוע</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="langs">
        <div class="wrap">
            <div class="section-head">
                <span class="tag">שפות נתמכות</span>
                <h2>35+ שפות, כולן בו-זמנית</h2>
            </div>
            <div class="lang-tags">
                <span class="lang-tag">עברית</span><span class="lang-tag">ערבית</span><span class="lang-tag">אנגלית</span>
                <span class="lang-tag">רוסית</span><span class="lang-tag">צרפתית</span><span class="lang-tag">ספרדית</span>
                <span class="lang-tag">גרמנית</span><span class="lang-tag">איטלקית</span><span class="lang-tag">פורטוגזית</span>
                <span class="lang-tag">סינית</span><span class="lang-tag">יפנית</span><span class="lang-tag">קוריאנית</span>
                <span class="lang-tag">הולנדית</span><span class="lang-tag">פולנית</span><span class="lang-tag">תאית</span>
                <span class="lang-tag">אוקראינית</span><span class="lang-tag">+19 שפות נוספות</span>
            </div>
        </div>
    </section>

    <section class="lead" id="lead">
        <div class="wrap">
            <div class="lead-grid">
                <div class="lead-copy">
                    <h2>נשמע מתאים לאירוע או לחברה שלך?</h2>
                    <p>השאירו פרטים ונחזור אליכם עם הצעת מחיר בשקלים, מותאמת למספר הדוברים, השפות ומשך האירוע. אפשר גם לדבר עכשיו.</p>
                    <div class="quick-contact">
                        @if ($phoneHref)
                            <a href="{{ $phoneHref }}">
                                <span class="ic"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                                <span class="qc-label">חייגו אלינו ישירות</span>
                            </a>
                        @endif
                        @if ($whatsappHref)
                            <a href="{{ $whatsappHref }}">
                                <span class="ic"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                                <span class="qc-label">פתחו וואטסאפ</span>
                            </a>
                        @endif
                        @if ($contactEmail)
                            <a href="mailto:{{ $contactEmail }}">
                                <span class="ic"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                                <span class="qc-label" style="direction:ltr; text-align:right;">{{ $contactEmail }}</span>
                            </a>
                        @endif
                    </div>
                </div>

                @if (session('success'))
                    <div class="lead-success" role="status">
                        <span class="lead-success-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                        <h2>הבקשה נשלחה!</h2>
                        <p>{{ session('success') }}</p>
                        <a href="{{ route('translate.index') }}" class="btn btn-ghost">שליחת בקשה נוספת</a>
                    </div>
                @else
                    <form action="{{ route('translate.store') }}" method="post" id="leadForm" class="lead-form" novalidate>
                        @csrf

                        @if ($errors->any())
                            <div class="form-alert" role="alert">
                                אנא השלימו את כל השדות המסומנים כדי שנוכל לשלוח את הבקשה.
                            </div>
                        @endif

                        <div class="field">
                            <label for="full_name">שם מלא</label>
                            <input type="text" id="full_name" name="full_name" required
                                value="{{ old('full_name') }}"
                                class="@error('full_name') is-invalid @enderror">
                            @error('full_name')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="field">
                            <label for="company_name">חברה / ארגון</label>
                            <input type="text" id="company_name" name="company_name"
                                value="{{ old('company_name') }}"
                                class="@error('company_name') is-invalid @enderror">
                            @error('company_name')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="field">
                            <label for="email">אימייל</label>
                            <input type="email" id="email" name="email" required
                                value="{{ old('email') }}"
                                class="@error('email') is-invalid @enderror">
                            @error('email')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="field">
                            <label for="phone">טלפון</label>
                            <input type="tel" id="phone" name="phone" required
                                value="{{ old('phone') }}"
                                class="@error('phone') is-invalid @enderror">
                            @error('phone')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="field">
                            <label for="need_type">סוג הצורך</label>
                            <select id="need_type" name="need_type" required
                                class="@error('need_type') is-invalid @enderror">
                                @foreach ($needTypes as $needType)
                                    <option value="{{ $needType }}" @selected(old('need_type', $needTypes[0]) === $needType)>
                                        {{ $needType }}
                                    </option>
                                @endforeach
                            </select>
                            @error('need_type')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="field">
                            <label for="message">פרטים נוספים (אופציונלי)</label>
                            <textarea id="message" name="message" placeholder="מספר משתתפים, שפות נדרשות, תאריך משוער..."
                                class="@error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="submit-btn">שליחת בקשה</button>
                        <p class="form-note">נחזור אליכם בתוך יום עסקים אחד</p>
                    </form>
                @endif
            </div>
        </div>
    </section>

    <footer class="translate-footer">
        <div class="wrap foot-inner">
            <span>{{ $siteName }} · {{ $settings['contact_address'] ?? 'ישראל' }}</span>

            @if (filled($socialLinks))
                <div class="foot-social">
                    @if (!empty($socialLinks['facebook']))
                        <a href="{{ $socialLinks['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                        </a>
                    @endif
                    @if (!empty($socialLinks['instagram']))
                        <a href="{{ $socialLinks['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram">
                            <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                        </a>
                    @endif
                    @if (!empty($socialLinks['linkedin']))
                        <a href="{{ $socialLinks['linkedin'] }}" target="_blank" rel="noopener" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                        </a>
                    @endif
                    @if (!empty($socialLinks['twitter']))
                        <a href="{{ $socialLinks['twitter'] }}" target="_blank" rel="noopener" aria-label="X">
                            <i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            @endif

            <a href="{{ url('/') }}" wire:navigate>{{ $homeHost }}</a>
        </div>
        <div class="foot-powered" style="text-align:center; margin-top:1rem; font-size:.8rem; opacity:.7;">
            Powered by Nubart
        </div>
    </footer>

    <script>
        (function () {
            var form = document.getElementById('leadForm');

            if (!form) return;

            form.querySelectorAll('input, select, textarea').forEach(function (field) {
                field.addEventListener('input', function () {
                    field.classList.remove('is-invalid');
                });
            });

            form.addEventListener('submit', function (event) {
                var firstInvalid = null;
                var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                form.querySelectorAll('[required]').forEach(function (field) {
                    var value = field.value.trim();
                    var valid = value !== '';

                    if (valid && field.type === 'email') {
                        valid = emailPattern.test(value);
                    }

                    if (!valid) {
                        field.classList.add('is-invalid');
                        firstInvalid = firstInvalid || field;
                    }
                });

                if (firstInvalid) {
                    event.preventDefault();
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInvalid.focus({ preventScroll: true });
                }
            });
        })();
    </script>

    @include('frontend.includes.success-toast')
    @livewireScripts
    <script src="{{ asset('frontend/js/navigation.js') }}" data-navigate-once></script>
</body>

</html>
