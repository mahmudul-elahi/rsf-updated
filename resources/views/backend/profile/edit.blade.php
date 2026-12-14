@use('Illuminate\Support\Facades\Storage')
@extends('backend.master')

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
            <h2 class="h4">Admin Profile Settings</h2>
            <p class="mb-0 text-muted">Manage your name, photo, email and password.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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

        </div>
    </div>
@endsection
