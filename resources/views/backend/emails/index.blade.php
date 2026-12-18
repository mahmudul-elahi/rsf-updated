@extends('backend.master')

@section('title', 'Messages')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-4">
        <div>
            <h2 class="h4 mb-0">Messages</h2>
            <p class="text-muted small mb-0">
                @if ($unreadMessages > 0)
                    {{ $unreadMessages }} of {{ $emails->total() }} {{ Str::plural('message', $emails->total()) }} unread. Starred messages stay at the top.
                @else
                    {{ $emails->total() }} {{ Str::plural('message', $emails->total()) }}, all read. Starred messages stay at the top.
                @endif
            </p>
        </div>
        <a href="{{ route('emails.trash') }}" class="btn btn-sm btn-outline-gray-800">
            <i class="bi bi-trash3" aria-hidden="true"></i> Deleted messages
        </a>
    </div>

    <div class="message-wrapper border-0 bg-white shadow rounded mb-4">
        @forelse ($emails as $email)
            <div class="card hover-state border-bottom rounded-0  {{ $loop->first ? 'rounded-top' : '' }} py-3">
                <div class="card-body d-flex align-items-center flex-wrap flex-lg-nowrap py-0">
                    <div class="col-1 align-items-center px-0 d-none d-lg-flex">
                        <form action="{{ route('messages.fav', $email) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <svg class="icon icon-sm rating-star d-none d-lg-inline-block {{ $email->is_fav ? 'gold' : 'currentColor' }}"
                                fill="currentColor" onclick="this.closest('form').submit()" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                        </form>
                    </div>
                    <div class="col-10 col-lg-2 ps-0 ps-lg-3 pe-lg-3">
                        <a href="{{ route('emails.show', $email) }}"
                            class="h6 text-reset text-decoration-none {{ $email->is_read ? 'fw-light' : 'fw-bolder' }} mb-0 stretched-link">{{ $email->full_name }}</a>
                    </div>
                    <div class="col-2 col-lg-2 d-flex align-items-center justify-content-end px-0 order-lg-4">
                        <div class="text-muted small d-none d-lg-block">{{ $email->created_at->diffForHumans() }}</div>
                        <x-admin.row-actions class="ms-3" :view="route('emails.show', $email)"
                            :delete="route('emails.destroy', $email)" confirm="Delete this message?">
                            @if (!$email->is_read)
                                <form action="{{ route('messages.read', $email) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-envelope-open" aria-hidden="true"></i> Mark as read
                                    </button>
                                </form>
                            @endif
                        </x-admin.row-actions>
                    </div>
                    <div class="col-12 col-lg-7 d-flex align-items-center mt-3 mt-lg-0 ps-0">
                        <span
                            class="{{ $email->is_read ? 'fw-light' : 'fw-bolder' }} ps-lg-5">{{ Str::limit($email->details, 100, '...') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                No messages yet. Messages sent from the website's contact forms will appear here.
            </div>
        @endforelse

        <div class="p-4 pb-3">
            {{ $emails->links() }}
        </div>
    </div>
@endsection
