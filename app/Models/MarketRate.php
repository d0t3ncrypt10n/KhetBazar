<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketRate extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'crop_name',
        'category_id',
        'mandi_name',
        'state',
        'min_price',
        'max_price',
        'modal_price',
        'unit',
        'source',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'min_price' => 'decimal:2',
            'max_price' => 'decimal:2',
            'modal_price' => 'decimal:2',
            'date' => 'date',
        ];
    }

    // ── Relationships ──

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
