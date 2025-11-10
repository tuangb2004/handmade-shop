<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'parent_id', 'description', 'image', 'status'];
    protected $table = 'categories';
    protected $primaryKey = 'id';

    // Quan hệ với sản phẩm
    public function sanPhams()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }

    // Quan hệ parent (cấp trên)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id');
    }

    // Quan hệ children (cấp dưới)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }

    // Tự động sinh slug từ name khi tạo hoặc update
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::updating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
}
