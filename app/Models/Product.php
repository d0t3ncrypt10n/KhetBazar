<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'farmer_id',
        'category_id',
        'title',
        'description',
        'quantity',
        'unit',
        'price_per_unit',
        'min_order_quantity',
        'harvest_date',
        'images',
        'address',
        'city',
        'state',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'is_active' => 'boolean',
            'price_per_unit' => 'decimal:2',
            'quantity' => 'decimal:2',
            'min_order_quantity' => 'decimal:2',
            'harvest_date' => 'date',
        ];
    }

    // ── Relationships ──

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get primary image URL with intelligent, multi-layer fallback.
     */
    public function getPrimaryImageUrlAttribute(): string
    {
        // 1. Custom uploaded image (if any)
        if ($this->images && count($this->images)) {
            $img = $this->images[0];
            if (filter_var($img, FILTER_VALIDATE_URL)) {
                return $img;
            }
            return \Illuminate\Support\Facades\Storage::url($img);
        }

        // 2. Keyword-based matching on product title (case-insensitive)
        $title = strtolower($this->title);
        $keywords = [
            'wheat' => 'wheat.png',
            'rice' => 'rice.png',
            'basmati' => 'rice.png',
            'paddy' => 'rice.png',
            'potato' => 'potato.png',
            'tomato' => 'tomato.png',
            'onion' => 'onion.png',
            'turmeric' => 'turmeric.png',
            'mustard' => 'mustard.png',
            'garlic' => 'garlic.png',
            'ginger' => 'ginger.png',
            'milk' => 'dairy.png',
            'paneer' => 'dairy.png',
            'apple' => 'fruits.png',
            'mango' => 'fruits.png',
        ];

        foreach ($keywords as $key => $filename) {
            if (str_contains($title, $key)) {
                if (file_exists(public_path('images/produce/' . $filename))) {
                    return asset('images/produce/' . $filename);
                }
            }
        }

        // 3. Category slug-based fallback (Subcategory first, then Parent)
        if ($this->category) {
            $slug = $this->category->slug;
            $catFilename = $slug . '.png';
            
            // Check if specific produce image exists for subcategory
            if (file_exists(public_path('images/produce/' . $catFilename))) {
                return asset('images/produce/' . $catFilename);
            }
            if (file_exists(public_path('images/categories/' . $catFilename))) {
                return asset('images/categories/' . $catFilename);
            }

            // Fallback to parent category image
            if ($this->category->parent) {
                $parentSlug = $this->category->parent->slug;
                $parentFilename = $parentSlug . '.png';
                if (file_exists(public_path('images/categories/' . $parentFilename))) {
                    return asset('images/categories/' . $parentFilename);
                }
            }
        }

        // 4. Ultimate general fallback
        return asset('images/categories/default.png');
    }
}
