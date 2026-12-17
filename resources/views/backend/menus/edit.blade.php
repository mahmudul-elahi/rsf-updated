@extends('backend.master')

@section('title', 'Edit Menu')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="bi bi-house-door"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('menus.index') }}">Menu Builder</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>
            <h2 class="h4 mb-1">Edit Menu Item</h2>
            <p class="mb-0 text-muted small">Update the label, link type, or position of this menu item.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">
            <div class="card border-0 shadow mb-4" style="border-radius:1rem;overflow:hidden">
                <div class="card-header bg-light border-bottom border-light py-3 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge text-bg-primary" style="font-size:0.7rem;text-transform:uppercase;letter-spacing:.04em">{{ $menu->type }}</span>
                        <span class="fw-semibold">{{ $menu->name }}</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <div class="fw-semibold mb-2"><i class="bi bi-exclamation-triangle-fill me-1"></i>Could not update menu item.</div>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('menus.update', $menu) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-medium">Label</label>
                            <input type="text" name="name" class="form-control" required
                                value="{{ old('name', $menu->name) }}" placeholder="Menu label">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Link Type</label>
                            <select name="type" id="menuType" class="form-select" required>
                                <optgroup label="Pages">
                                    <option value="home" {{ old('type', $menu->type) === 'home' ? 'selected' : '' }}>Home</option>
                                    <option value="products" {{ old('type', $menu->type) === 'products' ? 'selected' : '' }}>Products Listing</option>
                                    <option value="projects" {{ old('type', $menu->type) === 'projects' ? 'selected' : '' }}>Projects Listing</option>
                                    <option value="blogs" {{ old('type', $menu->type) === 'blogs' ? 'selected' : '' }}>Blogs Listing</option>
                                    <option value="contact" {{ old('type', $menu->type) === 'contact' ? 'selected' : '' }}>Contact</option>
                                    <option value="accessibility" {{ old('type', $menu->type) === 'accessibility' ? 'selected' : '' }}>Accessibility</option>
                                    <option value="page" {{ old('type', $menu->type) === 'page' ? 'selected' : '' }}>Dynamic Page</option>
                                </optgroup>
                                <optgroup label="Single Items">
                                    <option value="product" {{ old('type', $menu->type) === 'product' ? 'selected' : '' }}>Single Product</option>
                                    <option value="project" {{ old('type', $menu->type) === 'project' ? 'selected' : '' }}>Single Project</option>
                                    <option value="blog" {{ old('type', $menu->type) === 'blog' ? 'selected' : '' }}>Single Blog Post</option>
                                </optgroup>
                                <optgroup label="Other">
                                    <option value="custom" {{ old('type', $menu->type) === 'custom' ? 'selected' : '' }}>Custom URL</option>
                                </optgroup>
                            </select>
                        </div>

                        <div class="mb-3 {{ in_array(old('type', $menu->type), ['page', 'product', 'project', 'blog']) ? '' : 'd-none' }}"
                            id="typeIdField">
                            <label class="form-label fw-medium" id="typeIdLabel">
                                @php
                                    $currentType = old('type', $menu->type);
                                    echo match($currentType) {
                                        'page'    => 'Select Page',
                                        'product' => 'Select Product',
                                        'project' => 'Select Project',
                                        'blog'    => 'Select Blog Post',
                                        default   => 'Select',
                                    };
                                @endphp
                            </label>
                            <select name="type_id" id="typeIdSelect" class="form-select">
                                @if (old('type', $menu->type) === 'page')
                                    @foreach ($pages as $page)
                                        <option value="{{ $page->id }}" {{ old('type_id', $menu->type_id) == $page->id ? 'selected' : '' }}>
                                            {{ $page->title }}
                                        </option>
                                    @endforeach
                                @elseif (old('type', $menu->type) === 'product')
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" {{ old('type_id', $menu->type_id) == $product->id ? 'selected' : '' }}>
                                            {{ $product->heading }}
                                        </option>
                                    @endforeach
                                @elseif (old('type', $menu->type) === 'project')
                                    @foreach ($projects as $project)
                                        <option value="{{ $project->id }}" {{ old('type_id', $menu->type_id) == $project->id ? 'selected' : '' }}>
                                            {{ $project->title }}
                                        </option>
                                    @endforeach
                                @elseif (old('type', $menu->type) === 'blog')
                                    @foreach ($blogs as $blog)
                                        <option value="{{ $blog->id }}" {{ old('type_id', $menu->type_id) == $blog->id ? 'selected' : '' }}>
                                            {{ $blog->heading }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="mb-3 {{ old('type', $menu->type) === 'custom' ? '' : 'd-none' }}" id="urlField">
                            <label class="form-label fw-medium">Custom URL</label>
                            <input type="text" name="url" class="form-control"
                                value="{{ old('url', $menu->url) }}" placeholder="/custom-url">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Parent Item</label>
                            <select name="parent_id" class="form-select">
                                <option value="">— None (Top Level) —</option>
                                @foreach ($menus as $parentMenu)
                                    @if ($parentMenu->id !== $menu->id)
                                        <option value="{{ $parentMenu->id }}"
                                            {{ old('parent_id', $menu->parent_id) == $parentMenu->id ? 'selected' : '' }}>
                                            {{ $parentMenu->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <input type="hidden" name="is_active" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                    value="1" {{ old('is_active', $menu->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <input type="hidden" name="show_in_header" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="show_in_header" id="show_in_header"
                                    value="1" {{ old('show_in_header', $menu->show_in_header) ? 'checked' : '' }}>
                                <label class="form-check-label" for="show_in_header">Show in Top Menu</label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <input type="hidden" name="show_in_footer" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="show_in_footer" id="show_in_footer"
                                    value="1" {{ old('show_in_footer', $menu->show_in_footer) ? 'checked' : '' }}>
                                <label class="form-check-label" for="show_in_footer">Show in Footer</label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gray-800 flex-grow-1">
                                <i class="bi bi-check-lg me-1"></i>Update Menu Item
                            </button>
                            <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const menuType     = document.getElementById('menuType');
            const typeIdField  = document.getElementById('typeIdField');
            const typeIdSelect = document.getElementById('typeIdSelect');
            const typeIdLabel  = document.getElementById('typeIdLabel');
            const urlField     = document.getElementById('urlField');
            const selectedTypeId = @json(old('type_id', $menu->type_id));

            const pages    = @json($pages->toArray());
            const products = @json($products->toArray());
            const projects = @json($projects->toArray());
            const blogs    = @json($blogs->toArray());

            function syncTypeFields(type) {
                typeIdSelect.innerHTML = '';

                if (['page', 'product', 'project', 'blog'].includes(type)) {
                    typeIdField.classList.remove('d-none');
                    urlField.classList.add('d-none');

                    const map = {
                        page:    { label: 'Select Page',      items: pages,    key: 'title' },
                        product: { label: 'Select Product',   items: products, key: 'heading' },
                        project: { label: 'Select Project',   items: projects, key: 'title' },
                        blog:    { label: 'Select Blog Post',  items: blogs,    key: 'heading' },
                    };
                    const cfg = map[type];
                    typeIdLabel.textContent = cfg.label;
                    cfg.items.forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = item.id;
                        opt.textContent = item[cfg.key] || item.title || item.heading;
                        opt.selected = String(selectedTypeId) === String(item.id);
                        typeIdSelect.appendChild(opt);
                    });

                } else if (type === 'custom') {
                    typeIdField.classList.add('d-none');
                    urlField.classList.remove('d-none');
                } else {
                    typeIdField.classList.add('d-none');
                    urlField.classList.add('d-none');
                }
            }

            menuType.addEventListener('change', function () { syncTypeFields(this.value); });
            syncTypeFields(menuType.value);
        });
    </script>
@endpush
