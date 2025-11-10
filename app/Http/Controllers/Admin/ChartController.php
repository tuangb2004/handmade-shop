<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ChartController extends Controller
{
    // ==========================================================================================================
    // ===                                                     API                                            ===
    // ==========================================================================================================
    public function apiRevenueByCategory()
    {
        $validStatus = ['waiting', 'shipping', 'completed'];

        $byCat = Order::with(['details.product.category'])
            ->whereIn('status', $validStatus)
            ->get()
            ->flatMap(fn($order) => $order->details)
            ->groupBy(fn($item) => $item->product->category->name ?? "Category #{$item->product->category_id}")
            ->map(fn($details) => $details->sum(fn($i) => $i->price * $i->quantity))
            ->sortDesc();

        return response()->json([
            'labels' => $byCat->keys()->toArray(),
            'data'   => $byCat->values()->map(fn($v) => (float)$v)->toArray(),
        ]);
    }

    public function apiRevenueByDate()
    {
        $validStatus = ['waiting', 'shipping', 'completed'];
        $startDay = now()->subDays(29)->startOfDay();
        $endDay = now()->endOfDay();

        $byDate = Order::whereIn('status', $validStatus)
            ->whereBetween('created_at', [$startDay, $endDay])
            ->selectRaw('DATE(created_at) d, SUM(total_amount) revenue')
            ->groupBy('d')
            ->orderBy('d')
            ->get()
            ->keyBy('d');

        $labels = [];
        $data = [];
        for ($i = 0; $i < 30; $i++) {
            $d = $startDay->copy()->addDays($i)->toDateString();
            $labels[] = $d;
            $data[] = (float) ($byDate[$d]->revenue ?? 0);
        }

        return response()->json(compact('labels', 'data'));
    }

    public function apiRevenueByMonth()
    {
        $validStatus = ['waiting', 'shipping', 'completed'];
        $startMonth = now()->subMonths(11)->startOfMonth();

        $byMonth = Order::whereIn('status', $validStatus)
            ->where('created_at', '>=', $startMonth)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') ym, SUM(total_amount) revenue")
            ->groupBy('ym')
            ->orderBy('ym')
            ->get()
            ->keyBy('ym');

        $labels = [];
        $data = [];
        for ($i = 0; $i < 12; $i++) {
            $m = $startMonth->copy()->addMonths($i);
            $key = $m->format('Y-m');
            $labels[] = $m->format('m/Y');
            $data[] = (float) ($byMonth[$key]->revenue ?? 0);
        }

        return response()->json(compact('labels', 'data'));
    }

    public function apiRevenueByYear()
    {
        $validStatus = ['waiting', 'shipping', 'completed'];
        $byYear = Order::whereIn('status', $validStatus)
            ->selectRaw('YEAR(created_at) y, SUM(total_amount) revenue')
            ->groupBy('y')
            ->orderBy('y')
            ->get();

        return response()->json([
            'labels' => $byYear->pluck('y')->toArray(),
            'data'   => $byYear->pluck('revenue')->map(fn($v) => (float)$v)->toArray(),
        ]);
    }

    public function apiRevenueByPaymentMethod()
    {
        $validStatus = ['waiting', 'shipping', 'completed'];

        $labels = ['MOMO', 'COD'];
        $data = [
            (float) Order::whereIn('status', $validStatus)->where('payment_method', 'momo')->sum('total_amount'),
            (float) Order::whereIn('status', $validStatus)->where('payment_method', 'cod')->sum('total_amount'),
        ];

        return response()->json(compact('labels', 'data'));
    }

    // ==========================================================================================================
    // ===                                                     WEB                                            ===
    // ==========================================================================================================
    public function index()
    {
        // Chọn trạng thái đơn hàng hợp lệ để tính doanh thu
        $validStatus = ['waiting', 'shipping', 'completed'];

        /* 1) Doanh thu theo danh mục */
        $byCat = Order::with(['details.product.category'])
            ->whereIn('status', $validStatus)
            ->get()
            ->flatMap(fn($order) => $order->details)
            ->groupBy(fn($item) => $item->product->category->name ?? "Category #{$item->product->category_id}")
            ->map(fn($details) => $details->sum(fn($i) => $i->price * $i->quantity))
            ->sortDesc();

        $catLabels = $byCat->keys()->toArray();
        $catRevenue = $byCat->values()->map(fn($v) => (float)$v)->toArray();

        /* 2) Doanh thu theo ngày (30 ngày) */
        $startDay = Carbon::now()->subDays(29)->startOfDay();
        $endDay = Carbon::now()->endOfDay();

        $byDate = Order::whereIn('status', $validStatus)
            ->whereBetween('created_at', [$startDay, $endDay])
            ->selectRaw('DATE(created_at) d, SUM(total_amount) revenue')
            ->groupBy('d')
            ->orderBy('d')
            ->get()
            ->keyBy('d');

        $revDateLabels = [];
        $revDateData = [];
        for ($i = 0; $i < 30; $i++) {
            $d = $startDay->copy()->addDays($i)->toDateString();
            $revDateLabels[] = $d;
            $revDateData[] = (float) ($byDate[$d]->revenue ?? 0);
        }

        /* 3) Doanh thu theo tháng (12 tháng) */
        $startMonth = Carbon::now()->subMonths(11)->startOfMonth();
        $byMonth = Order::whereIn('status', $validStatus)
            ->where('created_at', '>=', $startMonth)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') ym, SUM(total_amount) revenue")
            ->groupBy('ym')
            ->orderBy('ym')
            ->get()
            ->keyBy('ym');

        $revMonthLabels = [];
        $revMonthData = [];
        for ($i = 0; $i < 12; $i++) {
            $m = $startMonth->copy()->addMonths($i);
            $key = $m->format('Y-m');
            $revMonthLabels[] = $m->format('m/Y');
            $revMonthData[] = (float) ($byMonth[$key]->revenue ?? 0);
        }

        /* 4) Doanh thu theo năm */
        $byYear = Order::whereIn('status', $validStatus)
            ->selectRaw('YEAR(created_at) y, SUM(total_amount) revenue')
            ->groupBy('y')
            ->orderBy('y')
            ->get();

        $revYearLabels = $byYear->pluck('y')->toArray();
        $revYearData = $byYear->pluck('revenue')->map(fn($v) => (float) $v)->toArray();

        /* 5) Doanh thu theo phương thức thanh toán */
        $paymentMethodLabels = ['MOMO', 'COD'];
        $paymentMethodRevenue = [
            (float) Order::whereIn('status', $validStatus)->where('payment_method', 'momo')->sum('total_amount'),
            (float) Order::whereIn('status', $validStatus)->where('payment_method', 'cod')->sum('total_amount'),
        ];

        return view('admin.charts.index', compact(
            'catLabels',
            'catRevenue',
            'revDateLabels',
            'revDateData',
            'revMonthLabels',
            'revMonthData',
            'revYearLabels',
            'revYearData',
            'paymentMethodLabels',
            'paymentMethodRevenue'
        ));
    }
}
