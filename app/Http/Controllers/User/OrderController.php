<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Momo;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{

    // ==========================================================================================================
    // ===                                                     API                                            ===
    // ==========================================================================================================
    public function apiIndex()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('details.product')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    public function apiShow(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Không có quyền'], 403);
        }

        $order->load('details.product');
        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    // ==========================================================================================================
    // ===                                                     WEB                                            ===
    // ==========================================================================================================
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('details.product')
            ->latest()
            ->get();


        return view('user.orders.index', compact('orders'));
    }


    /**
     * Lịch sử đơn hàng
     */
    public function orderHistory()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('user.orders.index', compact('orders'));
    }

    /**
     * Chi tiết đơn hàng
     */
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem đơn này.');
        }

        $order->load('items.product');
        return view('user.orders.show', compact('order'));
    }

    /**
     * Thanh toán lại bằng MoMo
     */
    public function payAgain(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền thanh toán đơn này.');
        }

        return view('user.momo.index', compact('order'));
    }

    /**
     * Thanh toán MoMo
     */
    public function momo_payment(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'card_number' => 'required',
            'account_name' => 'required',
            'momo_phone' => 'required',
            'pin_hash' => 'required',
        ]);

        $order = Order::findOrFail($request->order_id);

        if ($order->user_id !== Auth::id()) {
            return back()->with('error', 'Bạn không có quyền thao tác đơn này.');
        }

        if ($order->status === 'shipping') {
            return back()->with('error', 'Đơn hàng đã được thanh toán.');
        }

        $momo = Momo::where('card_number', $request->card_number)
            ->where('account_name', $request->account_name)
            ->where('momo_phone', $request->momo_phone)
            ->first();

        // Các trường hợp lỗi -> vẫn giữ paying
        if (!$momo) {
            $order->update(['status' => 'paying']);
            return back()->with('error', 'Thông tin MoMo không hợp lệ.');
        }
        if (!$momo->is_active) {
            $order->update(['status' => 'paying']);
            return back()->with('error', 'Tài khoản MoMo bị khóa.');
        }
        if ($momo->balance < $order->total_amount) {
            $order->update(['status' => 'paying']);
            return back()->with('error', 'Số dư MoMo không đủ.');
        }

        $attempts = session()->get('momo_attempt_' . $momo->id, 0);
        if (!$momo->checkPin($request->pin)) {
            $attempts++;
            session()->put('momo_attempt_' . $momo->id, $attempts);
            $order->update(['status' => 'paying']);

            if ($attempts >= 3) {
                $momo->update(['is_active' => 0]);
                session()->forget('momo_attempt_' . $momo->id);
                return back()->with('error', 'Bạn đã nhập sai quá 3 lần. Tài khoản bị khóa.');
            }

            return back()->with('error', 'Mã PIN sai. Lần thử ' . $attempts . '/3');
        }

        // Thành công
        DB::transaction(function () use ($order, $momo) {
            $momo->decrement('balance', $order->total_amount);
            $order->update(['status' => 'shipping']);
        });

        session()->forget('momo_attempt_' . $momo->id);

        return redirect()->route('user.orders.show', $order->id)
            ->with('success', 'Thanh toán MoMo thành công!');
    }

    public function callback(Request $request)
    {
        return redirect()->route('user.orders.index')->with('success', 'Thanh toán callback thành công!');
    }

    public function ipn(Request $request)
    {
        return response()->json(['message' => 'IPN received']);
    }

    /**
     * Mark completed (giao hàng xong)
     */
    public function markCompleted($orderId)
    {
        $order = Order::findOrFail($orderId);

        if ($order->status !== 'shipping') {
            return response()->json(['success' => false, 'message' => 'Không thể cập nhật trạng thái']);
        }

        $order->status = 'completed';
        $order->save();

        return response()->json(['success' => true]);
    }
}
