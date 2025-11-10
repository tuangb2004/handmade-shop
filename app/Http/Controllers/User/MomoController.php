<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Momo;
use App\Models\Order;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class MomoController extends Controller
{
    // 1. Hiển thị trang thanh toán MoMo
    public function showPaymentForm(Order $order)
    {
        return view('user.momo.payment', compact('order'));
    }

    // 2. Xử lý nhập thẻ và kiểm tra
    public function processPayment(Request $request, Order $order)
    {
        $request->validate([
            'card_number' => 'required|string',
            'momo_phone' => 'required|string',
            'account_name' => 'required|string',
            'pin' => 'required|string',
        ]);

        $momo = Momo::where('card_number', $request->card_number)
            ->where('momo_phone', $request->momo_phone)
            ->where('account_name', $request->account_name)
            ->first();

        if(!$momo){
            return back()->with('error', 'Thông tin thẻ không hợp lệ.');
        }

        if(!$momo->is_active){
            return back()->with('error', 'Tài khoản bị khóa.');
        }

        if($momo->balance < $order->total_amount){
            return back()->with('error', 'Số dư không đủ.');
        }

        // Kiểm tra pin
        if(Hash::check($request->pin, $momo->pin_hash)){
            DB::transaction(function() use($momo, $order){
                // Trừ tiền
                $momo->decrement('balance', $order->total_amount);
                // Cập nhật trạng thái order
                $order->update(['status' => 'paid']);
            });

            return redirect()->route('user.orders.index')->with('success', 'Thanh toán thành công!');
        } else {
            // Lưu số lần nhập sai
            $attempts = session()->get('momo_attempt_'.$momo->id, 0) + 1;
            session()->put('momo_attempt_'.$momo->id, $attempts);

            if($attempts >= 3){
                $momo->update(['is_active' => 0]);
                session()->forget('momo_attempt_'.$momo->id);
                return back()->with('error', 'Bạn đã nhập sai quá 3 lần. Tài khoản bị khóa.');
            }

            return back()->with('error', 'Mã PIN không đúng. Lần thử thứ ' . $attempts . '/3');
        }
    }
}
