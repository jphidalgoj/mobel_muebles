<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'slug',
        'name',
        'category_slug',
        'category_label',
        'price',
        'old_price',
        'badge',
        'rating',
        'reviews',
        'image',
        'gallery',
        'description',
        'dimensions',
        'materials',
        'colors',
        'variants',
        'in_stock',
        'is_featured',
        'order',
    ];

    protected $casts = [
        'price' => 'float',
        'old_price' => 'float',
        'rating' => 'float',
        'reviews' => 'integer',
        'gallery' => 'array',
        'colors' => 'array',
        'variants' => 'array',
        'in_stock' => 'boolean',
        'is_featured' => 'boolean',
        'order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Normalize stored image paths to root-relative (base-aware) URLs so they
     * work consistently across local, HTTPS proxies, and production subfolders.
     */
    public static function resolveImageUrl(?string $path): string
    {
        $raw = trim((string) $path);
        $base = '';
        if (!app()->runningInConsole() && request()) {
            $base = rtrim(request()->getBaseUrl(), '/');
        }

        if ($raw === '') {
            return $base . '/images/logo-dark.png';
        }

        $normalized = str_replace('\\', '/', $raw);

        if (preg_match('/^(https?:)?\/\//i', $normalized) || str_starts_with($normalized, 'data:')) {
            return $normalized;
        }

        $clean = ltrim($normalized, '/');
        if (str_starts_with(strtolower($clean), 'public/')) {
            $clean = substr($clean, 7);
        }

        return $base . '/' . $clean;
    }

    /**
     * Array structure for frontend compatibility (matches js/products-data.js schema)
     */
    public function toFrontendArray(): array
    {
        $resolvedMain = self::resolveImageUrl($this->image);
        $rawGallery = is_array($this->gallery) && count($this->gallery) > 0
            ? $this->gallery
            : [$this->image];

        $resolvedGallery = array_values(array_unique(array_filter(array_map(
            fn ($item) => $item ? self::resolveImageUrl((string) $item) : null,
            $rawGallery
        ))));

        if (empty($resolvedGallery)) {
            $resolvedGallery = [$resolvedMain];
        }

        return [
            'id' => $this->slug ?: (string) $this->id,
            'db_id' => $this->id,
            'name' => $this->name,
            'category' => $this->category_slug,
            'categoryLabel' => $this->category_label,
            'price' => $this->price,
            'oldPrice' => $this->old_price,
            'badge' => $this->badge,
            'rating' => $this->rating,
            'reviews' => $this->reviews,
            'image' => $resolvedMain,
            'gallery' => $resolvedGallery,
            'description' => $this->description ?: '',
            'dimensions' => $this->dimensions ?: '',
            'materials' => $this->materials ?: '',
            'colors' => $this->colors ?: [],
            'variants' => $this->variants ?: [],
            'inStock' => (bool) $this->in_stock,
        ];
    }
}
