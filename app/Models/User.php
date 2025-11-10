<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory; // 👈 thiếu use này
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail // 👈 nếu bạn muốn xác thực email
{
    use HasApiTokens, HasFactory, Notifiable;

    // Bảng trong DB
    protected $table = 'users';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'address',
        'is_active',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Kiểm tra người dùng còn hoạt động
    public function isActive()
    {
        return $this->is_active;
    }

    public function favourites()
    {
        return $this->hasMany(Favourite::class);
    }
}
