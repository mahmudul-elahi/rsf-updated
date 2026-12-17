@extends('backend.master')

@section('title', 'Client Logos')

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
                    <li class="breadcrumb-item active" aria-current="page">Client Logos</li>
                </ol>
            </nav>
            <h2 class="h4">Client Logos</h2>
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
        <form action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-2 align-items-center">
                <div class="col-md-2"><input type="text" name="name" class="form-control" placeholder="Client name" aria-label="Client name" value="" required></div>
                <div class="col-md-2">
                    <select name="type" class="form-select" aria-label="Type">
                        @foreach (\App\Enums\ClientType::cases() as $type)
                            <option value="{{ $type->value }}" @selected($loop->first)>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3"><input type="file" name="logo" class="form-control" accept="image/*" aria-label="Logo"></div>
                <div class="col-md-2"><input type="url" name="website" class="form-control" placeholder="Website (optional)" aria-label="Website" value=""></div>
                <div class="col-md-1"><input type="number" min="0" name="sort_order" class="form-control" placeholder="Order" aria-label="Order" value=""></div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Add Client</button></div>
            </div>
        </form>
    </div>

    @forelse ($clients as $client)
        <div class="card card-body border-0 shadow mb-3">
            <form action="{{ route('clients.update', $client) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @if ($client->logo)
                    <img src="{{ asset($client->logo) }}" alt="{{ $client->name }}" height="48" class="mb-3">
                @else
                    <p class="small text-muted mb-2">No logo yet. The name is shown on the site.</p>
                @endif
                <div class="row g-2 align-items-center">
                <div class="col-md-2"><input type="text" name="name" class="form-control" placeholder="Client name" aria-label="Client name" value="{{ $client->name }}" required></div>
                <div class="col-md-2">
                    <select name="type" class="form-select" aria-label="Type">
                        @foreach (\App\Enums\ClientType::cases() as $type)
                            <option value="{{ $type->value }}" @selected($client->type === $type)>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3"><input type="file" name="logo" class="form-control" accept="image/*" aria-label="Logo"></div>
                <div class="col-md-2"><input type="url" name="website" class="form-control" placeholder="Website (optional)" aria-label="Website" value="{{ $client->website }}"></div>
                <div class="col-md-1"><input type="number" min="0" name="sort_order" class="form-control" placeholder="Order" aria-label="Order" value="{{ $client->sort_order }}"></div>
                <div class="col-md-2"><button type="submit" class="btn btn-outline-gray-800 w-100">Save</button></div>
                </div>
            </form>
            <form action="{{ route('clients.destroy', $client) }}" method="POST" class="mt-2">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger"
                    data-confirm="Delete this client?">Delete</button>
            </form>
        </div>
    @empty
        <p class="text-center text-muted">No logos yet. The strips are hidden on the site.</p>
    @endforelse
@endsection
