@extends('backend.master')

@section('title', 'Team')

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
                    <li class="breadcrumb-item active" aria-current="page">Team</li>
                </ol>
            </nav>
            <h2 class="h4">Team</h2>
            <p class="mb-0">People shown on the About page. A person with an author page can be chosen as the author of articles.</p>
        </div>
        <a href="{{ route('team-members.create') }}" class="btn btn-sm btn-gray-800 d-inline-flex align-items-center">
            <i class="bi bi-plus-lg me-2"></i>
            Add Person
        </a>
    </div>

    <div class="card card-body border-0 shadow table-responsive">
        <table class="table align-middle mb-0 hide-sm-col-3 hide-sm-col-4 hide-sm-col-5">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Articles</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td>
                            @if ($member->photo)
                                <img src="{{ asset($member->photo) }}" alt="" width="48" height="48" class="rounded" style="object-fit: cover">
                            @endif
                        </td>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->role }}</td>
                        <td>
                            <span class="badge {{ $member->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $member->is_published ? 'Published' : 'Hidden' }}</span>
                            @if ($member->hasPublicProfile())
                                <a href="{{ route('authors.show', $member) }}" target="_blank" rel="noopener">Author page</a>
                            @endif
                        </td>
                        <td>{{ $member->blogs_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('team-members.edit', $member) }}" class="btn btn-sm btn-outline-gray-800">Edit</a>
                            <form action="{{ route('team-members.destroy', $member) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                    data-confirm="Delete this person?">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No people yet. The team section is hidden on the About page.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
