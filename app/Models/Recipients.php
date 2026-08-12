<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable('blast_id', 'contact_id', 'name', 'mobile_num', 'status', 'error_message', 'sent_at')]
class Recipients extends Model
{
    use SoftDeletes;

    const STATUS_QUEUED = 'queued';
    const STATUS_SENT = 'sent';
    const STATUS_FAILED = 'failed';

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime'
        ];
    }

    public function blast(): BelongsTo
    {
        return $this->belongsTo(Blast::class);
    }

    public function scopeSent(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_SENT);
    }

    public function scopeQueued(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_QUEUED);
    }

    public function scopeFailed(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    public function scopeForUser(Builder $query, ?int $userId = null): Builder
    {
        return $query->whereHas('blast', fn ($qu) => $qu->where('user_id', $userId));
    }
}
