@if (session('success'))
    <div class="rsf-toast" id="rsfToast" role="status" aria-live="polite" dir="rtl">
        <span class="rsf-toast__icon">✓</span>
        <span class="rsf-toast__text">{{ session('success') }}</span>
        <button type="button" class="rsf-toast__close" aria-label="סגירה"
            onclick="document.getElementById('rsfToast').remove()">&times;</button>
    </div>

    <style>
        .rsf-toast {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%) translateY(-12px);
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 92%;
            background: #ffffff;
            color: #163a25;
            border: 1px solid #cfe9d9;
            border-right: 4px solid #1c8a4e;
            border-radius: 8px;
            box-shadow: 0 12px 30px rgba(16, 42, 73, 0.15);
            padding: 13px 16px;
            font-family: "Heebo", system-ui, -apple-system, sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            z-index: 99999;
            opacity: 0;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .rsf-toast.is-visible {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .rsf-toast__icon {
            flex: 0 0 auto;
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #1c8a4e;
            color: #ffffff;
            border-radius: 50%;
            font-size: 0.8rem;
        }

        .rsf-toast__text {
            flex: 1 1 auto;
        }

        .rsf-toast__close {
            flex: 0 0 auto;
            background: none;
            border: 0;
            font-size: 1.3rem;
            line-height: 1;
            color: #8a98a5;
            cursor: pointer;
            padding: 0;
        }

        .rsf-toast__close:hover {
            color: #5a6672;
        }
    </style>

    <script>
        (function () {
            var toast = document.getElementById('rsfToast');
            if (!toast) {
                return;
            }

            requestAnimationFrame(function () {
                toast.classList.add('is-visible');
            });

            setTimeout(function () {
                toast.classList.remove('is-visible');
                setTimeout(function () {
                    toast.remove();
                }, 350);
            }, 4500);
        })();
    </script>
@endif
