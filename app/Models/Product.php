<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'description',
        'price',
        'sale_price',
        'material',
        'image',
        'tags',
        'rating',
        'rating_count',
        'sold_count',
        'benefit',
        'is_active'
    ];

    public function orders()
{
    return $this->hasMany(OrderDetail::class, 'product_id', 'id');
}


    // Quan hệ với category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    // Quan hệ với hình ảnh
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id');
    }

    // Quan hệ với chi tiết sản phẩm
    public function details()
    {
        return $this->hasMany(ProductDetail::class, 'product_id', 'id');
    }

    // Quan hệ biến thể sản phẩm (dropdown)
    public function variants()
    {
        return $this->hasMany(ProductDetail::class, 'product_id', 'id')
            ->select('id', 'product_id', 'color', 'variant', 'length', 'width', 'height', 'weight', 'stock');
    }

    // Accessor đảm bảo rating luôn >= 0
    public function getRatingAttribute($value)
    {
        return $value ?? 0;
    }

    public function getRatingCountAttribute($value)
    {
        return $value ?? 0;
    }

    public function carts()
    {
        return $this->hasMany(AddToCart::class, 'product_id');
    }

    // Auto-generate slug và sale_price
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
            if (empty($product->sale_price)) {
                $product->sale_price = $product->price;
            }
        });

        static::updating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
            if (empty($product->sale_price)) {
                $product->sale_price = $product->price;
            }
        });
    }
}
