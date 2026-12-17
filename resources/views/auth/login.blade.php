@extends('auth.master')

@section('content')
    <section class="vh-lg-100 mt-5 mt-lg-0 bg-soft d-flex align-items-center">
        <div class="container">
            <p class="text-center">
                <a href="{{ route('home') }}" class="d-flex align-items-center justify-content-center">
                    <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                    Back to homepage
                </a>
            </p>
            <div class="row justify-content-center form-bg-image"
                data-background-lg="{{ asset('backend/img/illustrations/signin.svg') }}">
                <div class="col-12 d-flex align-items-center justify-content-center">
                    <div class="bg-white shadow border-0 rounded border-light p-4 p-lg-5 w-100 fmxw-500">
                        <div class="text-center text-md-center mb-4 mt-md-0">
                            <h1 class="mb-0 h3">Sign in to the admin</h1>
                        </div>
                        @if (session('status'))
                            <div class="alert alert-success mb-4" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST" class="mt-4">
                            @csrf
                            <!-- Form -->
                            <div class="form-group mb-4">
                                <label for="email">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="basic-addon1">
                                        <svg class="icon icon-xs text-gray-600" fill="currentColor" viewBox="0 0 20 20"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z">
                                            </path>
                                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z">
                                            </path>
                                        </svg>
                                    </span>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                        value="{{ old('email') }}" placeholder="example@company.com" id="email" autofocus required>
                                </div>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- End of Form -->
                            <div class="form-group">
                                <!-- Form -->
                                <div class="form-group mb-4">
                                    <label for="password">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="basic-addon2">
                                            <svg class="icon icon-xs text-gray-600" fill="currentColor" viewBox="0 0 20 20"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd"
                                                    d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                        <input type="password" name="password" placeholder="Password" class="form-control"
                                            id="password" required>
                                    </div>
                                </div>
                                <!-- End of Form -->
                                <div class="d-flex justify-content-between align-items-top mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                        <label class="form-check-label mb-0" for="remember">
                                            Remember me
                                        </label>
                                    </div>
                                    <div><a href="{{ route('password.request') }}" class="small text-right">Lost
                                            password?</a></div>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-gray-800">Sign in</button>
                            </div>
                        </form>

                        <div class="passkey-signin" data-passkey-signin hidden>
                            <div class="passkey-divider"><span>or</span></div>
                            <form id="passkey-login-form" method="POST" action="{{ route('passkeys.login') }}"
                                data-options-url="{{ route('passkeys.authentication_options') }}">
                                @csrf
                                <input type="hidden" name="start_authentication_response">
                                <input type="hidden" name="remember" value="0">
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-outline-gray-800 d-inline-flex align-items-center justify-content-center">
                                        <i class="bi bi-fingerprint me-2" aria-hidden="true"></i>Sign in with a passkey
                                    </button>
                                </div>
                            </form>
                            <p class="text-danger small text-center mt-3 mb-0" data-passkey-status role="status" aria-live="polite">{{ session('authenticatePasskey::message') ? 'That passkey didn’t work. Try again, or sign in with your password.' : '' }}</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('style')
    <style>
        .passkey-divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.5rem 0;
            color: #94a3b8;
            font-size: 0.8125rem;
        }

        .passkey-divider::before,
        .passkey-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }
    </style>
@endsection

@section('script')
    <script src="{{ asset('backend/vendor/simplewebauthn-browser/simplewebauthn-browser.umd.min.js') }}"></script>
    <script>
        (function () {
            var block = document.querySelector('[data-passkey-signin]');
            var webauthn = window.SimpleWebAuthnBrowser;

            if (!block || !webauthn || !webauthn.browserSupportsWebAuthn()) {
                return;
            }

            block.hidden = false;

            var form = document.getElementById('passkey-login-form');
            var status = block.querySelector('[data-passkey-status]');
            var button = form.querySelector('button[type="submit"]');

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                status.textContent = '';
                button.disabled = true;

                fetch(form.dataset.optionsUrl, { headers: { 'Accept': 'application/json' } })
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error('options');
                        }

                        return response.json();
                    })
                    .then(function (options) {
                        return webauthn.startAuthentication({ optionsJSON: options });
                    })
                    .then(function (answer) {
                        form.querySelector('[name="start_authentication_response"]').value = JSON.stringify(answer);
                        form.querySelector('[name="remember"]').value = document.getElementById('remember').checked ? '1' : '0';
                        form.submit();
                    })
                    .catch(function (error) {
                        button.disabled = false;
                        status.textContent = error && error.name === 'NotAllowedError'
                            ? 'Passkey sign-in was cancelled.'
                            : 'Passkey sign-in didn’t work. Try again, or sign in with your password.';
                    });
            });
        })();
    </script>
@endsection
