<?php

namespace App\Models;

use Database\Factories\EmailFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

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
     * Messages that have been in the trash longer than TRASH_DAYS.
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        return static::onlyTrashed()->where('deleted_at', '<=', now()->subDays(self::TRASH_DAYS));
    }
}
