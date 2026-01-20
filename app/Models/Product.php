<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'slug',
        'description',
        'price',
        'quantity',
        'attributes',
        'is_active',
        'has_variations'
    ];

    protected $casts = [
        'attributes' => 'array',
        'is_active' => 'boolean',
        'has_variations' => 'boolean',
        'price' => 'decimal:2'
    ];

    // العلاقات
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function variations()
    {
        return $this->hasMany(ProductVariation::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('quantity', '>', 0)
            ->orWhereHas('variations', function ($q) {
                $q->where('stock', '>', 0);
            });
    }

    public function scopeWithDiscount($query)
    {
        return $query->whereHas('variations', function ($q) {
            $q->whereNotNull('sale_price')
                ->whereColumn('sale_price', '<', 'price');
        });
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByCategorySlug($query, $slug)
    {
        return $query->whereHas('category', function ($q) use ($slug) {
            $q->where('slug', $slug)->where('is_active', true);
        });
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('description', 'like', "%{$search}%")
            ->orWhere('sku', 'like', "%{$search}%");
    }

    public function scopePriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    // Attribute Accessor للصورة الأساسية
    public function getPrimaryImageAttribute()
    {
        $image = $this->images()->where('is_primary', true)->first();
        if (!$image && $this->images()->exists()) {
            $image = $this->images()->first();
        }
        return $image ? asset('storage/' . $image->url) : null;
    }

    // الحصول على السعر بعد الخصم
    public function getDiscountedPriceAttribute()
    {
        if ($this->has_variations && $this->variations()->exists()) {
            return $this->variations()->min('sale_price') ?? $this->variations()->min('price');
        }
        return $this->price;
    }

    // التحقق من وجود خصم
    public function getHasDiscountAttribute()
    {
        if ($this->has_variations) {
            return $this->variations()->whereNotNull('sale_price')
                ->whereColumn('sale_price', '<', 'price')
                ->exists();
        }
        return false;
    }
}
