@extends('backend.master')

@section('title', 'Deleted messages')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-4">
        <div>
            <h2 class="h4 mb-0">Deleted messages</h2>
            <p class="text-muted small mb-0">
                Deleted messages stay here for {{ $keepDays }} days, then they are removed for good.
            </p>
        </div>
        <a href="{{ route('emails.index') }}" class="btn btn-sm btn-outline-gray-800">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to inbox
        </a>
    </div>

    <div class="message-wrapper border-0 bg-white shadow rounded mb-4">
        @forelse ($emails as $email)
            <div class="card border-bottom rounded-0 {{ $loop->first ? 'rounded-top' : '' }} py-3">
                <div class="card-body d-flex align-items-center flex-wrap flex-lg-nowrap py-0">
                    <div class="col-10 col-lg-3 ps-0 pe-lg-3">
                        <span class="h6 fw-light mb-0">{{ $email->full_name }}</span>
                    </div>
                    <div class="col-2 col-lg-2 d-flex align-items-center justify-content-end px-0 order-lg-4">
                        <div class="text-muted small d-none d-lg-block">Deleted {{ $email->deleted_at->diffForHumans() }}</div>
                        <x-admin.row-actions class="ms-3">
                            <form action="{{ route('emails.restore', $email) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> Restore
                                </button>
                            </form>
                            <div class="dropdown-divider" role="separator"></div>
                            <form action="{{ route('emails.force-destroy', $email) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dropdown-item row-actions-danger" data-confirm="Delete this message for good? This cannot be undone.">
                                    <i class="bi bi-trash3" aria-hidden="true"></i> Delete for good
                                </button>
                            </form>
                        </x-admin.row-actions>
                    </div>
                    <div class="col-12 col-lg-7 d-flex align-items-center mt-3 mt-lg-0 ps-0">
                        <span class="fw-light ps-lg-5">{{ Str::limit($email->details, 100, '...') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-5">
                <i class="bi bi-trash3 fs-1 d-block mb-2" aria-hidden="true"></i>
                The trash is empty.
            </div>
        @endforelse

        <div class="p-4 pb-3">
            {{ $emails->links() }}
        </div>
    </div>
@endsection
