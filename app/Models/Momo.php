<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Momo extends Model
{
    use HasFactory;

    protected $table = 'momo';
    protected $fillable = [
        'momo_phone',
        'account_name',
        'balance',
        'is_active',
        'pin_hash',
        'card_number',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'balance' => 'decimal:2',
    ];

    // Kiểm tra PIN
    public function checkPin($pin_hash)
    {
        return Hash::check($pin_hash, $this->pin_hash);
    }

    // Setter pin
    public function setPinAttribute($value)
    {
        $this->attributes['pin_hash'] = Hash::make($value);
    }
}
