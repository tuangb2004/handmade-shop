<?php
namespace App\Http\Controllers;

use App\Models\OrderDetail;
use App\Models\Review;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $productId)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:20480'
        ]);

        $user = Auth::user();

        // Kiểm tra user đã mua sản phẩm chưa
        $hasBought = OrderDetail::whereHas('order', function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->where('status', 'completed'); // đơn đã hoàn tất
        })->where('product_id', $productId)->exists();

        if (!$hasBought) {
            return back()->withErrors('Bạn chưa mua sản phẩm này, không thể đánh giá.');
        }

        // Upload media nếu có
        $mediaPaths = [];
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $mediaPaths[] = $file->store('reviews', 'public');
            }
        }

        Review::create([
            'user_id'    => $user->id,
            'product_id' => $productId,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
            'media'      => $mediaPaths,
        ]);

        return back()->with('success', 'Đánh giá của bạn đã được ghi nhận.');
    }
}
