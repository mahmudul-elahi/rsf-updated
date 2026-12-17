@use('Illuminate\Support\Facades\Storage')
@extends('backend.master')

@section('title', 'My profile')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            <i class="bi bi-house-door"></i>
                        </a>
                    </li>
                    <li class="breadcrumb-item active">Admin Profile</li>
                </ol>
            </nav>
            <h2 class="h4">My profile</h2>
            <p class="mb-0 text-muted">Manage your name, photo, email and password.</p>
        </div>
    </div>


    <div class="row g-4">

        {{-- Left column: profile info card --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow text-center">
                <div class="card-body py-5">
                    {{-- Avatar --}}
                    @if (auth()->user()->avatar)
                        <img src="{{ Storage::url(auth()->user()->avatar) }}"
                            class="rounded-circle object-fit-cover mb-3"
                            style="width:100px;height:100px" alt="Avatar">
                    @else
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold mx-auto mb-3"
                            style="width:100px;height:100px;background:#6366f1;font-size:36px">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif

                    <h5 class="mb-1 fw-bold">{{ auth()->user()->name }}</h5>
                    <p class="text-muted small mb-4">{{ auth()->user()->email }}</p>

                    <form action="{{ route('admin.profile.info') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3 text-start">
                            <label for="name" class="form-label fw-semibold">Display Name</label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 text-start">
                            <label for="avatar" class="form-label fw-semibold">Profile Photo</label>
                            <input type="file" name="avatar" id="avatar" accept="image/*"
                                class="form-control @error('avatar') is-invalid @enderror">
                            <div class="form-text">JPG, PNG or WebP — max 10MB</div>
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-person-check me-2"></i> Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Right column: email + password --}}
        <div class="col-lg-8 d-flex flex-column gap-4">

            <div class="card border-0 shadow">
                <div class="card-header bg-white border-bottom pt-4 pb-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-envelope me-2 text-primary"></i>Change Email</h5>
                    <p class="text-muted small mb-0 mt-1">This email is used for admin login.</p>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.profile.email') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3 align-items-end">
                            <div class="col-sm">
                                <label for="email" class="form-label fw-semibold">Email Address</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-auto">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-envelope-check me-1"></i> Update Email
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow">
                <div class="card-header bg-white border-bottom pt-4 pb-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-shield-lock me-2 text-primary"></i>Change Password</h5>
                    <p class="text-muted small mb-0 mt-1">Enter your current password to set a new one.</p>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-sm-12">
                                <label for="current_password" class="form-label fw-semibold">Current Password</label>
                                <input type="password" name="current_password" id="current_password"
                                    class="form-control @error('current_password') is-invalid @enderror" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-6">
                                <label for="password" class="form-label fw-semibold">New Password</label>
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-6">
                                <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-shield-check me-1"></i> Update Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow mt-4" id="passkeys">
                <div class="card-header bg-white border-bottom pt-4 pb-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-fingerprint me-2 text-primary"></i>Passkeys</h5>
                    <small class="text-muted">Sign in with your fingerprint, face or device PIN instead of a password.</small>
                </div>
                <div class="card-body">
                    @if ($passkeys->isEmpty())
                        <p class="text-muted small mb-4">No passkeys yet. Add one on each phone or computer you sign in from.</p>
                    @else
                        <ul class="passkey-list mb-4">
                            @foreach ($passkeys as $passkey)
                                <li class="passkey-item">
                                    <span class="passkey-icon" aria-hidden="true"><i class="bi bi-key"></i></span>
                                    <div class="passkey-text">
                                        <span class="d-block fw-semibold text-truncate">{{ $passkey->name }}</span>
                                        <small class="d-block text-muted">
                                            Added {{ $passkey->created_at->diffForHumans() }}.
                                            {{ $passkey->last_used_at ? 'Last used '.$passkey->last_used_at->diffForHumans().'.' : 'Not used yet.' }}
                                        </small>
                                    </div>
                                    <form action="{{ route('admin.passkeys.destroy', $passkey->id) }}" method="POST" class="ms-auto">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger admin-icon-button" aria-label="Remove {{ $passkey->name }}" title="Remove"
                                            data-confirm="Remove the passkey “{{ $passkey->name }}”? You can no longer sign in with it.">
                                            <i class="bi bi-trash3" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <form action="{{ route('admin.passkeys.store') }}" method="POST" data-passkey-create
                        data-options-url="{{ route('admin.passkeys.options') }}">
                        @csrf
                        <input type="hidden" name="passkey">
                        <label for="passkey-name" class="form-label fw-semibold">Add a passkey on this device</label>
                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <input type="text" name="name" id="passkey-name" maxlength="100" required
                                class="form-control @error('name', 'passkeys') is-invalid @enderror"
                                value="{{ old('name') }}" placeholder="Name, e.g. Work laptop" data-passkey-name>
                            <button type="submit" class="btn btn-primary text-nowrap">
                                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Add passkey
                            </button>
                        </div>
                        @if ($errors->passkeys->any())
                            <div class="text-danger small mt-2">{{ $errors->passkeys->first() }}</div>
                        @endif
                        <div class="text-danger small mt-2" data-passkey-status role="status" aria-live="polite"></div>
                    </form>
                    <p class="text-muted small mb-0 mt-3" data-passkey-unsupported hidden>This browser can’t create passkeys. Try a recent version of Chrome, Safari, Edge or Firefox.</p>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('style')
    <style>
        .passkey-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .passkey-item {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid #eef2f6;
        }

        .passkey-item:first-child {
            padding-top: 0;
        }

        .passkey-icon {
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #e8eff7;
            color: var(--admin-brand, #164778);
        }

        .passkey-text {
            min-width: 0;
        }
    </style>
@endsection

@push('scripts')
    <script src="{{ asset('backend/vendor/simplewebauthn-browser/simplewebauthn-browser.umd.min.js') }}"></script>
    <script>
        (function () {
            var form = document.querySelector('[data-passkey-create]');
            var webauthn = window.SimpleWebAuthnBrowser;

            if (!form) {
                return;
            }

            if (!webauthn || !webauthn.browserSupportsWebAuthn()) {
                form.hidden = true;
                document.querySelector('[data-passkey-unsupported]').hidden = false;

                return;
            }

            var nameField = form.querySelector('[data-passkey-name]');
            var status = form.querySelector('[data-passkey-status]');
            var button = form.querySelector('button[type="submit"]');
            var agent = navigator.userAgent;

            if (!nameField.value) {
                nameField.value = /iPhone/.test(agent) ? 'iPhone'
                    : /iPad/.test(agent) ? 'iPad'
                    : /Android/.test(agent) ? 'Android phone'
                    : /Mac/.test(agent) ? 'Mac'
                    : /Windows/.test(agent) ? 'Windows computer'
                    : '';
            }

            form.addEventListener('submit', function (event) {
                event.preventDefault();

                if (!form.reportValidity()) {
                    return;
                }

                status.textContent = '';
                button.disabled = true;

                fetch(form.dataset.optionsUrl, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value },
                }).then(function (response) {
                    if (!response.ok) {
                        throw new Error('options');
                    }

                    return response.json();
                }).then(function (options) {
                    return webauthn.startRegistration({ optionsJSON: options });
                }).then(function (passkey) {
                    form.querySelector('[name="passkey"]').value = JSON.stringify(passkey);
                    form.submit();
                }).catch(function (error) {
                    button.disabled = false;
                    status.textContent = error && error.name === 'NotAllowedError'
                        ? 'No passkey was added: the request was cancelled or timed out.'
                        : error && error.name === 'InvalidStateError'
                            ? 'This device already has a passkey for your account.'
                            : 'The passkey could not be added. Try again.';
                });
            });
        })();
    </script>
@endpush
