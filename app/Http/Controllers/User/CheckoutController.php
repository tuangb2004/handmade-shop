<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\AddToCart;
use App\Models\ProductDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    /**
     * Hiển thị trang checkout
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $selected = $request->input('selected_items', []);
        $cartItems = AddToCart::with('product')
            ->where('user_id', $user->id)
            ->whereIn('id', $selected)
            ->get();

        $total = $cartItems->sum(fn($item) => $item->quantity * $item->sale_price);

        return view('user.checkout.index', compact('user', 'cartItems', 'total'));
    }

    /**
     * Xử lý đặt hàng
     */
    public function process(Request $request)
    {
        $request->validate([
            'street' => 'required|string',
            'ward' => 'required|string',
            'city' => 'required|string',
            'payment_method' => 'required|in:cod,momo',
        ]);

        $user = Auth::user();
        $selected = $request->input('selected_items', []);

        $cartItems = AddToCart::with('product.details')
            ->where('user_id', $user->id)
            ->whereIn('id', $selected)
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Bạn chưa chọn sản phẩm nào để thanh toán.');
        }

        DB::beginTransaction();
        try {
            $total = $cartItems->sum(fn($item) => $item->quantity * ($item->sale_price ?? $item->product->price));

            $order = Order::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'address' => $request->street . ', ' . $request->ward . ', ' . $request->city,
                'phone' => $user->phone,
                'email' => $user->email,
                'note' => $request->note,
                'payment_method' => $request->payment_method,
                'total_amount' => $total,
                'status' => $request->payment_method == 'cod' ? 'waiting' : 'paying',
            ]);

            foreach ($cartItems as $item) {
                $detail = $item->product->details()
                    ->where('color', $item->color)
                    ->where('variant', $item->variant)
                    ->first();

                if (!$detail) {
                    DB::rollBack();
                    return back()->with('error', 'Sản phẩm không tồn tại');
                }
                if ($detail->stock < $item->quantity) {
                    DB::rollBack();
                    return back()->with('error', 'Sản phẩm không đủ số lượng');
                }

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->sale_price ?? $detail->price ?? $item->product->price,
                    'color' => $item->color,
                    'variant' => $item->variant,
                ]);

                $detail->decrement('stock', $item->quantity);
            }

            // chỉ xóa những item đã chọn
            AddToCart::where('user_id', $user->id)->whereIn('id', $selected)->delete();

            DB::commit();

            if ($request->payment_method == 'momo') {
                return $this->momo_payment(new Request([
                    'order_id'   => $order->id,
                    'total_momo' => $order->total_amount,
                ]));
            }

            return redirect()->route('user.orders.index')->with('success', 'Đặt hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi: ' . $e->getMessage());
        }
    }


    /**
     * Lịch sử đơn hàng của user
     */
    public function orderHistory()
    {
        $orders = Order::with('items.product')->where('user_id', Auth::id())->latest()->get();
        return view('user.orders.index', compact('orders'));
    }

    /**
     * Chi tiết đơn hàng
     */
    public function orderDetail(Order $order)
    {
        $order->load('items.product');
        return view('user.orders.show', compact('order'));
    }

    public function momo_payment(Request $request)
    {
        $request->validate([
            'order_id'   => 'required|exists:orders,id',
            'total_momo' => 'required|numeric|min:1',
        ]);

        $localOrderId = (string) $request->input('order_id'); // id trong bảng orders

        $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
        $partnerCode = 'MOMOBKUN20180529';
        $accessKey   = 'klm05TvNBzhg7h7j';
        $secretKey   = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';

        $orderInfo   = "Thanh toán đơn #{$localOrderId} qua MoMo";
        $amount      = (string) intval($request->input('total_momo'));
        $orderId     = 'ORD-' . $localOrderId . '-' . time(); // unique gửi MoMo
        $redirectUrl = route('user.momo.return');
        $ipnUrl      = route('user.momo.ipn');
        $extraData   = $localOrderId; // <-- GHI order_id local vào đây

        $requestId   = (string) time();
        $requestType = "payWithATM";

        $rawHash = "accessKey={$accessKey}"
            . "&amount={$amount}"
            . "&extraData={$extraData}"
            . "&ipnUrl={$ipnUrl}"
            . "&orderId={$orderId}"
            . "&orderInfo={$orderInfo}"
            . "&partnerCode={$partnerCode}"
            . "&redirectUrl={$redirectUrl}"
            . "&requestId={$requestId}"
            . "&requestType={$requestType}";

        $signature = hash_hmac('sha256', $rawHash, $secretKey);

        $data = [
            'partnerCode' => $partnerCode,
            'partnerName' => "Test",
            'storeId'     => "MomoTestStore",
            'requestId'   => $requestId,
            'amount'      => $amount,
            'orderId'     => $orderId,
            'orderInfo'   => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl'      => $ipnUrl,
            'lang'        => 'vi',
            'extraData'   => $extraData,
            'requestType' => $requestType,
            'signature'   => $signature,
        ];

        $payload = json_encode($data, JSON_UNESCAPED_UNICODE);
        $result  = $this->execPostRequest($endpoint, $payload);
        $jsonResult = json_decode($result, true);

        if (isset($jsonResult['payUrl'])) {
            return redirect()->away($jsonResult['payUrl']);
        }

        return back()->with('error', $jsonResult['message'] ?? 'Lỗi MoMo');
    }


    public function execPostRequest($url, $data)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data)
            )
        );
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        //execute post
        $result = curl_exec($ch);
        //close connection
        curl_close($ch);
        return $result;
    }

    public function momo_return(Request $request)
    {
        Log::info('MoMo return GET', $request->all());

        $resultCode = $request->query('resultCode');
        $message    = $request->query('message');
        $extraData  = $request->query('extraData'); // chính là order_id local

        try {
            if ($resultCode == '0' && !empty($extraData)) {
                $order = Order::find($extraData);
                if ($order) {
                    $order->status = 'shipping';
                    $order->save();
                    return redirect()->route('user.orders.index')
                        ->with('success', 'Thanh toán MoMo thành công.');
                }
            }
            return redirect()->route('user.orders.index')
                ->with('error', 'Thanh toán thất bại: ' . ($message ?? 'Lỗi từ MoMo'));
        } catch (\Exception $e) {
            Log::error('Error in momo_return', ['ex' => $e->getMessage(), 'request' => $request->all()]);
            return redirect()->route('user.orders.index')
                ->with('error', 'Có lỗi khi xử lý callback MoMo.');
        }
    }


    /**
     * MoMo IPN (server -> server)
     * MoMo sẽ POST kết quả giao dịch tới ipnUrl để server bạn cập nhật trạng thái.
     */
    public function momo_ipn(Request $request)
    {
        $payload = $request->all();
        Log::info('MoMo IPN', $payload);

        $resultCode = $payload['resultCode'] ?? null;
        $extraData  = $payload['extraData'] ?? null;

        if ($resultCode == '0' && !empty($extraData)) {
            $order = Order::find($extraData);
            if ($order) {
                $order->status = 'shipping';
                $order->save();
                Log::info('Order updated via MoMo IPN', ['order_id' => $order->id]);
            }
        }

        return response()->json(['status' => 0, 'message' => 'OK']);
    }
}
