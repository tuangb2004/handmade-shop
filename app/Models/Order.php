<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'address',
        'phone',
        'email',
        'total_amount',
        'payment_method',
        'status',
        'note'
    ];

    /**
     * Một đơn hàng thuộc về một người dùng
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Một đơn hàng có nhiều chi tiết sản phẩm
     */
    public function details()
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }
}
