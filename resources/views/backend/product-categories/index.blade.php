@extends('backend.master')

@section('title', 'Product categories')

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
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Product categories</li>
                </ol>
            </nav>
            <h2 class="h4">Product categories</h2>
            <p class="mb-0">These are the group titles on the products page, in this order. A category without products is not shown. Choose the category of a product on its edit page.</p>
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
        <h3 class="h6 mb-3">Add a category</h3>
        <form action="{{ route('product-categories.store') }}" method="POST">
            @csrf
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md"><input type="text" name="name" dir="rtl" class="form-control" placeholder="Category name" aria-label="Category name" value="" required></div>
                <div class="col-4 col-md-2"><input type="number" min="0" name="sort_order" class="form-control" placeholder="Order" aria-label="Order" value=""></div>
                <div class="col-8 col-md-auto"><button type="submit" class="btn btn-primary w-100">Add category</button></div>
                <div class="col-12"><textarea name="description" dir="rtl" rows="2" maxlength="500" class="form-control" placeholder="Short text under the title (optional)" aria-label="Category text"></textarea></div>
            </div>
        </form>
    </div>

    @forelse ($categories as $category)
        <div class="card card-body border-0 shadow mb-3 admin-inline-item">
            <form action="{{ route('product-categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-2 align-items-center">
                    <div class="col-12 col-md"><input type="text" name="name" dir="rtl" class="form-control" placeholder="Category name" aria-label="Category name" value="{{ $category->name }}" required></div>
                    <div class="col-4 col-md-2"><input type="number" min="0" name="sort_order" class="form-control" placeholder="Order" aria-label="Order" value="{{ $category->sort_order }}"></div>
                    <div class="col col-md-auto"><button type="submit" class="btn btn-outline-gray-800 w-100">Save</button></div>
                    <div class="col-auto">
                        <button type="submit" form="delete-category-{{ $category->id }}" class="btn btn-outline-danger admin-icon-button" aria-label="Delete {{ $category->name }}" title="Delete"
                            data-confirm="Delete this category? Its products stay on the site under “Other solutions”."><i class="bi bi-trash3" aria-hidden="true"></i></button>
                    </div>
                    <div class="col-12"><textarea name="description" dir="rtl" rows="2" maxlength="500" class="form-control" placeholder="Short text under the title (optional)" aria-label="Category text">{{ $category->description }}</textarea></div>
                </div>
            </form>
            <small class="text-muted d-block mt-2">{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</small>
            <form id="delete-category-{{ $category->id }}" action="{{ route('product-categories.destroy', $category) }}" method="POST" hidden>
                @csrf
                @method('DELETE')
            </form>
        </div>
    @empty
        <p class="text-center text-muted">No categories yet. All products are shown in one group.</p>
    @endforelse
@endsection
