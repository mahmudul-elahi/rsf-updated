<?php

namespace App\Models;

use Database\Factories\EmailFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Email extends Model
{
    /** @use HasFactory<EmailFactory> */
    use HasFactory, Prunable, SoftDeletes;

    /**
     * Days a deleted message stays in the trash before it is removed for good.
     */
    public const TRASH_DAYS = 30;

    protected $fillable = [
        'full_name',
        'company_name',
        'email',
        'phone',
        'details',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_fav' => 'boolean',
        'read_at' => 'immutable_datetime',
    ];

    /**
     * The message in one line, or the site and phone when the form did not ask for a message.
     */
    public function excerpt(): string
    {
        return Str::limit($this->details ?: implode(', ', array_filter([$this->company_name, $this->phone])), 100);
    }

    /**
     * Messages that have been in the trash longer than TRASH_DAYS.
     *
     * @return Builder<Email>
     */
    public function prunable(): Builder
    {
        return static::onlyTrashed()->where('deleted_at', '<=', now()->subDays(self::TRASH_DAYS));
    }
}
