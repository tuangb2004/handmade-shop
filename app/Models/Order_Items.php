<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order_Items extends Model
{
    use HasFactory;

    /**
     * Các cột có thể gán giá trị hàng loạt
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
    ];

    /**
     * Một mục sản phẩm thuộc về một đơn hàng
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Một mục sản phẩm liên kết với một sản phẩm
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
