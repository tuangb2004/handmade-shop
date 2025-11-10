<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function index()
    {
        return view('seller.dashboard'); // tạo file resources/views/seller/dashboard.blade.php
    }
}
