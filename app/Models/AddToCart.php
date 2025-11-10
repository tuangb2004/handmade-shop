<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddToCart extends Model
{
    use HasFactory;

    protected $table = 'add_to_cart';

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'sale_price',
        'color',
        'variant'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
