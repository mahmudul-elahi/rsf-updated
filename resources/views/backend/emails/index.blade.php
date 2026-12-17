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
                        <div class="dropdown ms-3"><button type="button" class="btn btn-sm fs-6 px-1 py-0 dropdown-toggle"
                                id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false"><svg
                                    class="icon icon-xs" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z">
                                    </path>
                                </svg></button>
                            <div class="dropdown-menu dashboard-dropdown dropdown-menu-start mt-2 py-1" style="">
                                <a class="dropdown-item d-flex align-items-center"
                                    href="{{ route('emails.show', $email) }}">
                                    <svg class="dropdown-icon text-gray-400 me-2" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M2.94 6.412A2 2 0 002 8.108V16a2 2 0 002 2h12a2 2 0 002-2V8.108a2 2 0 00-.94-1.696l-6-3.75a2 2 0 00-2.12 0l-6 3.75zm2.615 2.423a1 1 0 10-1.11 1.664l5 3.333a1 1 0 001.11 0l5-3.333a1 1 0 00-1.11-1.664L10 11.798 5.555 8.835z"
                                            clip-rule="evenodd"></path>
                                    </svg> View </a>

                                @if (!$email->is_read)
                                    <form action="{{ route('messages.read', $email) }}" method="POST"
                                        id="mark-read-{{ $email->id }}" class="d-none">
                                        @csrf
                                        @method('PATCH')
                                    </form>
                                    <a class="dropdown-item d-flex align-items-center"
                                        href="{{ route('messages.read', $email) }}"
                                        onclick="event.preventDefault(); document.getElementById('mark-read-{{ $email->id }}').submit();">
                                        <svg class="dropdown-icon text-gray-400 me-2" fill="currentColor"
                                            viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"></path>
                                            <path fill-rule="evenodd"
                                                d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z"
                                                clip-rule="evenodd"></path>
                                        </svg> Mark as read </a>
                                @endif

                                <div role="separator" class="dropdown-divider my-1"></div>
                                <a href="#" class="dropdown-item d-flex align-items-center"
                                    data-confirm="Delete this message?" data-confirm-form="delete-form-{{ $email->id }}">

                                    <svg class="dropdown-icon text-danger me-2" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    Remove
                                </a>

                                <form id="delete-form-{{ $email->id }}"
                                    action="{{ route('emails.destroy', $email) }}" method="POST"
                                    style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>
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
