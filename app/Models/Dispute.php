<?php

namespace App\Models;

use App\Enums\DisputeStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dispute extends Model
{
    protected $fillable = [
        'order_id',
        'raised_by',
        'against',
        'reason',
        'description',
        'status',
        'resolution_notes',
        'resolved_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => DisputeStatus::class,
        ];
    }

    // ── Relationships ──

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function raisedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'raised_by');
    }

    public function against(): BelongsTo
    {
        return $this->belongsTo(User::class, 'against');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
