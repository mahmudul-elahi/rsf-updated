@extends('backend.master')

@section('title', 'Product Categories')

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
                    <li class="breadcrumb-item active" aria-current="page">Product Categories</li>
                </ol>
            </nav>
            <h2 class="h4">Product Categories</h2>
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
        <form action="{{ route('product-categories.store') }}" method="POST">
            @csrf
            <div class="row g-2 align-items-center">
                <div class="col-md-8"><input type="text" name="name" dir="rtl" class="form-control" placeholder="Category name" aria-label="Category name" value="" required></div>
                <div class="col-md-2"><input type="number" min="0" name="sort_order" class="form-control" placeholder="Order" aria-label="Order" value=""></div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Add Category</button></div>
            </div>
        </form>
    </div>

    @forelse ($categories as $category)
        <div class="card card-body border-0 shadow mb-3">
            <form action="{{ route('product-categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-2 align-items-center">
                    <div class="col-md-8"><input type="text" name="name" dir="rtl" class="form-control" placeholder="Category name" aria-label="Category name" value="{{ $category->name }}" required></div>
                    <div class="col-md-2"><input type="number" min="0" name="sort_order" class="form-control" placeholder="Order" aria-label="Order" value="{{ $category->sort_order }}"></div>
                    <div class="col-md-2"><button type="submit" class="btn btn-outline-gray-800 w-100">Save</button></div>
                </div>
            </form>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <form action="{{ route('product-categories.destroy', $category) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"
                        data-confirm="Delete this category? Its products stay on the site under “Other solutions”.">Delete</button>
                </form>
                <small class="text-muted">{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</small>
            </div>
        </div>
    @empty
        <p class="text-center text-muted">No categories yet. All products are shown in one group.</p>
    @endforelse
@endsection
