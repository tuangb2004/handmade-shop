<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Favourite;
use Illuminate\Support\Facades\Auth;

class FavouriteController extends Controller
{
    // ==========================================================================================================
    // ===                                                     API                                            ===
    // ==========================================================================================================
    // Lấy danh sách favourites (API)
    public function apiIndex()
    {
        $user = Auth::user();

        $favourites = Favourite::with('product')
            ->where('user_id', $user->id)
            ->get();

        return response()->json([
            'success' => true,
            'count' => $favourites->count(),
            'data' => $favourites
        ]);
    }

    // Toggle favourite (API)
    public function apiToggle($productId)
    {
        $userId = Auth::id();

        $favourite = Favourite::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($favourite) {
            $favourite->delete();
            $message = 'Đã bỏ yêu thích';
        } else {
            Favourite::create([
                'user_id' => $userId,
                'product_id' => $productId
            ]);
            $message = 'Đã thêm vào yêu thích';
        }

        $favouriteCount = Favourite::where('user_id', $userId)->count();

        return response()->json([
            'success' => true,
            'message' => $message,
            'favouriteCount' => $favouriteCount
        ]);
    }


    // ==========================================================================================================
    // ===                                                     WEB                                            ===
    // ==========================================================================================================
    // Hiển thị danh sách favourite
    public function index()
    {
        $user = Auth::user();
        $favourites = Favourite::with('product')
            ->where('user_id', $user->id)
            ->get();

        // Số lượng favourite hiện tại
        $favouriteCount = $favourites->count();

        return view('user.favourites.index', compact('favourites', 'favouriteCount'));
    }

    // Toggle favourite bằng AJAX
    public function toggle(Request $request, $productId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để sử dụng chức năng này.'
            ]);
        }

        $userId = Auth::id();

        $favourite = Favourite::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($favourite) {
            $favourite->delete();
            $message = 'Đã bỏ yêu thích';
        } else {
            Favourite::create([
                'user_id' => $userId,
                'product_id' => $productId
            ]);
        }

        // Lấy số lượng favourites mới
        $favouriteCount = Favourite::where('user_id', $userId)->count();

        return response()->json([
            'success' => true,
            'message' => $message,
            'favouriteCount' => $favouriteCount
        ]);
    }
}
