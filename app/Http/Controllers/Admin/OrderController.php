<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // ==============================================================================================================
    // ===                                                  API                                                   ===
    // ==============================================================================================================
    public function apiIndex()
    {
        $orders = Order::with('details.product')->get();

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    public function apiUpdateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:waiting,shipping,completed,cancelled,returned',
        ]);

        $order->status = $validated['status'];
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái thành công',
            'order'   => $order
        ]);
    }
    
    // ==============================================================================================================
    // ===                                                  WEB                                                   ===
    // ==============================================================================================================
    /**
     * Hiển thị tất cả đơn hàng cho admin
     */
    public function index()
    {
        $orders = Order::with('details.product')->get();
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Cập nhật trạng thái giao hàng
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:waiting,shipping,completed,cancelled,returned',
        ]);

        $order->status = $validated['status'];
        $order->save();

        return response()->json(['success' => true]);
    }
}
