@extends('backend.master')

@section('title', 'Edit menu item')

@section('content')
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}" aria-label="Dashboard"><i class="bi bi-house-door"></i></a>
                </li>
                <li class="breadcrumb-item"><a href="{{ route('menus.index') }}">Menu builder</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
        <h2 class="h4 mb-1">Edit “<span dir="auto">{{ $menu->name }}</span>”</h2>
        <p class="mb-0 text-muted small">Change what it says, where it links, or where it shows.</p>
    </div>

    <div class="row">
        <div class="col-lg-8 col-xl-6">
            <div class="card border-0 shadow mb-4">
                <div class="card-body p-3 p-md-4">
                    <form action="{{ route('menus.update', $menu) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('backend.menus.form', ['menu' => $menu])
                        <div class="d-flex flex-column-reverse flex-sm-row gap-2">
                            <a href="{{ route('menus.index') }}" class="btn btn-outline-gray-500">Cancel</a>
                            <button type="submit" class="btn btn-gray-800 flex-sm-grow-1">
                                <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Save changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
