<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Controllers\Controller;
use App\Models\AddToCart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Thêm sản phẩm vào giỏ
     */
    public function add(Request $request, $slug)
    {
        if (!Auth::check()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'redirect' => route('auth.showLogin', ['redirect' => 'cart'])
                ]);
            }
            return redirect()->route('auth.showLogin', ['redirect' => 'cart']);
        }

        $user_id = Auth::id();
        $product = Product::where('slug', $slug)->firstOrFail();
        $price_to_use = $product->sale_price ?? $product->price;

        $quantity = (int) $request->input('quantity', 1);
        $color = $request->input('color', null);
        $variant = $request->input('variant', null);

        // Nếu sản phẩm có chi tiết thì bắt buộc phải chọn color/variant
        $hasDetails = $product->details()->exists();
        if ($hasDetails && (empty($color) || empty($variant))) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng chọn màu sắc và kích thước'
                ]);
            }
            return back()->with('error', 'Vui lòng chọn màu sắc và kích thước');
        }

        // Tìm hoặc tạo mới cart item
        $cartItem = AddToCart::firstOrCreate(
            [
                'user_id'    => $user_id,
                'product_id' => $product->id,
                'color'      => $color,
                'variant'    => $variant
            ],
            [
                'quantity'   => 0,
                'sale_price' => $price_to_use
            ]
        );

        $cartItem->increment('quantity', $quantity);

        // Đếm tổng số sản phẩm trong giỏ
        $cartCount = AddToCart::where('user_id', $user_id)->sum('quantity');

        if ($request->ajax()) {
            return response()->json([
                'success'   => true,
                'cartCount' => $cartCount,
                'message'   => 'Đã thêm sản phẩm vào giỏ'
            ]);
        }

        // Nếu là mua ngay thì chuyển sang checkout
        if ($request->has('redirect_to_checkout')) {
            return redirect()->route('user.checkout.index');
        }

        return redirect()->route('user.cart.index')->with('success', 'Đã thêm sản phẩm');
    }

    /**
     * Hiển thị giỏ hàng (WEB + API)
     */
    public function index(Request $request)
    {
        $cartItems = AddToCart::with(['product.details'])
            ->where('user_id', Auth::id())
            ->get();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'cart'    => $cartItems
            ]);
        }

        return view('user.cart.index', compact('cartItems'));
    }

    /**
     * Xóa sản phẩm khỏi giỏ
     */
    public function remove($id)
    {
        AddToCart::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Cập nhật 1 field của cart item (AJAX)
     */
    public function updateField(Request $request, $id)
    {
        $cartItem = AddToCart::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if ($cartItem) {
            if ($request->has('quantity')) {
                $cartItem->quantity = max(1, (int) $request->quantity);
            }
            if ($request->has('color')) {
                $cartItem->color = $request->color;
            }
            if ($request->has('variant')) {
                $cartItem->variant = $request->variant;
            }
            $cartItem->save();

            $totalCart = AddToCart::where('user_id', Auth::id())
                ->sum(DB::raw('quantity * sale_price'));

            return response()->json([
                'success'   => true,
                'itemTotal' => $cartItem->quantity * $cartItem->sale_price,
                'cartTotal' => $totalCart
            ]);
        }

        return response()->json(['success' => false], 404);
    }

    /**
     * Cập nhật số lượng cart item
     */
    public function update(Request $request, $id)
    {
        $cartItem = AddToCart::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if ($cartItem) {
            $quantity = max(1, (int) $request->input('quantity', 1));
            $cartItem->quantity = $quantity;
            $cartItem->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }
}
