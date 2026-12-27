@extends('backend.master')

@section('title', 'Client logos')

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
                    <li class="breadcrumb-item active" aria-current="page">Client logos</li>
                </ol>
            </nav>
            <h2 class="h4">Client logos</h2>
            <p class="mb-0">Clients are shown on the homepage and the About page; partners and brands on the About page only. A client without a logo is shown by name. Add only logos RSF has permission to show.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-body border-0 shadow mb-4">
        <form action="{{ route('clients.visibility') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="is_visible" value="0">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" role="switch" name="is_visible" id="logos-visible" value="1"
                    aria-describedby="logos-visible-hint" onchange="this.form.requestSubmit()" @checked($areLogosVisible)>
                <label class="form-check-label fw-bold" for="logos-visible">Show client logos on the website</label>
                <small class="d-block text-muted" id="logos-visible-hint">
                    @if ($areLogosVisible)
                        On: visitors see the logos on the homepage and the About page.
                    @else
                        Off: the logos are hidden from visitors. You can still add and edit clients below.
                    @endif
                </small>
            </div>
            <noscript><button type="submit" class="btn btn-primary btn-sm mt-3">Save</button></noscript>
        </form>
    </div>

    <div class="card card-body border-0 shadow mb-4">
        <h3 class="h6 mb-3">Add a client</h3>
        <form action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md"><input type="text" name="name" class="form-control" placeholder="Client name" aria-label="Client name" value="" required></div>
                <div class="col-7 col-md-3">
                    <select name="type" class="form-select" aria-label="Type">
                        @foreach (\App\Enums\ClientType::cases() as $type)
                            <option value="{{ $type->value }}" @selected($loop->first)>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-5 col-md-2"><input type="number" min="0" name="sort_order" class="form-control" placeholder="Order" aria-label="Order" value=""></div>
                <div class="w-100 d-none d-md-block"></div>
                <div class="col-12 col-md-5"><input type="file" name="logo" class="form-control" accept="image/*" aria-label="Logo"></div>
                <div class="col-12 col-md"><input type="url" name="website" class="form-control" dir="ltr" placeholder="Website (optional)" aria-label="Website" value=""></div>
                <div class="col-12 col-md-auto"><button type="submit" class="btn btn-primary w-100">Add client</button></div>
            </div>
        </form>
    </div>

    @forelse ($clients as $client)
        <div class="card card-body border-0 shadow mb-3 admin-inline-item">
            <form action="{{ route('clients.update', $client) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-2 align-items-center">
                <div class="col-auto">
                    @if ($client->logo)
                        <img src="{{ asset($client->logo) }}" alt="" class="admin-logo-thumb">
                    @else
                        <span class="admin-logo-thumb" aria-hidden="true">{{ mb_substr($client->name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="col"><input type="text" name="name" class="form-control" placeholder="Client name" aria-label="Client name" value="{{ $client->name }}" required></div>
                <div class="w-100 d-md-none"></div>
                <div class="col-7 col-md-3">
                    <select name="type" class="form-select" aria-label="Type">
                        @foreach (\App\Enums\ClientType::cases() as $type)
                            <option value="{{ $type->value }}" @selected($client->type === $type)>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-5 col-md-2"><input type="number" min="0" name="sort_order" class="form-control" placeholder="Order" aria-label="Order" value="{{ $client->sort_order }}"></div>
                <div class="w-100 d-none d-md-block"></div>
                <div class="col-12 col-md-5"><input type="file" name="logo" class="form-control" accept="image/*" aria-label="Logo"></div>
                <div class="col-12 col-md"><input type="url" name="website" class="form-control" dir="ltr" placeholder="Website (optional)" aria-label="Website" value="{{ $client->website }}"></div>
                <div class="col col-md-auto"><button type="submit" class="btn btn-outline-gray-800 w-100">Save</button></div>
                <div class="col-auto">
                    <button type="submit" form="delete-client-{{ $client->id }}" class="btn btn-outline-danger admin-icon-button" aria-label="Delete {{ $client->name }}" title="Delete"
                        data-confirm="Delete this client?"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                </div>
                </div>
            </form>
            @unless ($client->logo)
                <small class="text-muted d-block mt-2">No logo yet. The name is shown on the site.</small>
            @endunless
            <form id="delete-client-{{ $client->id }}" action="{{ route('clients.destroy', $client) }}" method="POST" hidden>
                @csrf
                @method('DELETE')
            </form>
        </div>
    @empty
        <p class="text-center text-muted">No logos yet. The strips are hidden on the site.</p>
    @endforelse
@endsection
