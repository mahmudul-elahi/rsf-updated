<?php

namespace App\Services\Backend;

use App\Mail\AdminEmailReply;
use App\Models\Email;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EmailService
{
    /**
     * The inbox, with favourites first.
     *
     * @return LengthAwarePaginator<int, Email>
     */
    public function paginate(): LengthAwarePaginator
    {
        return Email::orderBy('is_fav', 'desc')->latest()->paginate(10);
    }

    /**
     * @return LengthAwarePaginator<int, Email>
     */
    public function paginateTrash(): LengthAwarePaginator
    {
        return Email::onlyTrashed()->latest('deleted_at')->paginate(10);
    }

    public function unreadCount(): int
    {
        return Email::where('is_read', false)->count();
    }

    /**
     * Opening a message marks it as read, and keeps the time it was first read.
     */
    public function open(Email $email): void
    {
        if (! $email->is_read) {
            $this->markAsRead($email);
        }
    }

    public function markAsRead(Email $email): void
    {
        $email->forceFill([
            'is_read' => true,
            'read_at' => now(),
        ])->save();
    }

    public function toggleFavourite(Email $email): void
    {
        $email->forceFill([
            'is_fav' => ! $email->is_fav,
        ])->save();
    }

    /**
     * @return bool Whether the mail server accepted the reply
     */
    public function reply(Email $email, string $recipientEmail, string $subject, string $message): bool
    {
        try {
            Mail::to($recipientEmail)->send(new AdminEmailReply(
                recipientName: $email->full_name,
                subjectLine: $subject,
                messageBody: $message,
            ));
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        return true;
    }

    public function moveToTrash(Email $email): void
    {
        $email->delete();
    }

    public function restore(Email $email): void
    {
        $email->restore();
    }

    public function deleteForGood(Email $email): void
    {
        $email->forceDelete();
    }
}
