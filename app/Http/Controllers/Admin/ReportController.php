<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportsExport;

class ReportController extends Controller
{
    // ==========================================================================================================
    // ===                                                     API                                            ===
    // ==========================================================================================================
    public function apiSummary(Request $request)
    {
        $validStatus = ['waiting', 'shipping', 'completed'];

        $totalRevenue = (float) Order::whereIn('status', $validStatus)->sum('total_amount');
        $totalOrders = Order::whereIn('status', $validStatus)->count();
        $totalCustomers = DB::table('users')->where('role', 'customer')->count();

        return response()->json([
            'totalRevenue'   => $totalRevenue,
            'totalOrders'    => $totalOrders,
            'totalCustomers' => $totalCustomers,
        ]);
    }

    public function apiCategoryRevenue()
    {
        $validStatus = ['waiting', 'shipping', 'completed'];

        $categoryRevenue = DB::table('order_details')
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereIn('orders.status', $validStatus)
            ->select(
                'products.category_id',
                DB::raw('SUM(order_details.price * order_details.quantity) AS total_revenue'),
                DB::raw('SUM(order_details.quantity) AS total_qty')
            )
            ->groupBy('products.category_id')
            ->orderByDesc('total_revenue')
            ->get();

        $categoriesMap = DB::table('categories')->pluck('name', 'id')->toArray();

        $data = $categoryRevenue->map(function ($r) use ($categoriesMap) {
            return [
                'category' => $categoriesMap[$r->category_id] ?? "Danh mục #{$r->category_id}",
                'total_revenue' => (float) $r->total_revenue,
                'total_qty' => (int) $r->total_qty,
            ];
        });

        return response()->json($data);
    }

    public function apiRevenueByDate()
    {
        $validStatus = ['waiting', 'shipping', 'completed'];

        $startDay = now()->subDays(29)->startOfDay();
        $endDay = now()->endOfDay();

        $byDate = Order::whereIn('status', $validStatus)
            ->whereBetween('created_at', [$startDay, $endDay])
            ->selectRaw('DATE(created_at) AS date, SUM(total_amount) AS total_revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total_revenue', 'date')
            ->toArray();

        $revenueByDate = [];
        for ($i = 0; $i < 30; $i++) {
            $d = $startDay->copy()->addDays($i)->toDateString();
            $revenueByDate[] = [
                'date' => $d,
                'total_revenue' => isset($byDate[$d]) ? (float)$byDate[$d] : 0
            ];
        }

        return response()->json($revenueByDate);
    }

    public function apiRevenueByMonth()
    {
        $validStatus = ['waiting', 'shipping', 'completed'];

        $startMonth = now()->subMonths(11)->startOfMonth();
        $byMonth = Order::whereIn('status', $validStatus)
            ->where('created_at', '>=', $startMonth)
            ->selectRaw('DATE_FORMAT(created_at,"%Y-%m") AS month, SUM(total_amount) AS total_revenue')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total_revenue', 'month')
            ->toArray();

        $revenueByMonth = [];
        for ($i = 0; $i < 12; $i++) {
            $m = $startMonth->copy()->addMonths($i);
            $key = $m->format('Y-m');
            $revenueByMonth[] = [
                'month' => $key,
                'total_revenue' => isset($byMonth[$key]) ? (float)$byMonth[$key] : 0
            ];
        }

        return response()->json($revenueByMonth);
    }

    public function apiRevenueByYear()
    {
        $validStatus = ['waiting', 'shipping', 'completed'];

        $startYear = now()->subYears(4)->startOfYear();
        $byYear = Order::whereIn('status', $validStatus)
            ->where('created_at', '>=', $startYear)
            ->selectRaw('YEAR(created_at) AS year, SUM(total_amount) AS total_revenue')
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('total_revenue', 'year')
            ->toArray();

        $revenueByYear = [];
        for ($i = 0; $i < 5; $i++) {
            $y = $startYear->copy()->addYears($i)->year;
            $revenueByYear[] = [
                'year' => $y,
                'total_revenue' => isset($byYear[$y]) ? (float)$byYear[$y] : 0
            ];
        }

        return response()->json($revenueByYear);
    }

    // ==========================================================================================================
    // ===                                                     WEB                                            ===
    // ==========================================================================================================
    public function index(Request $request)
    {
        // Chọn các đơn hợp lệ (status = completed, shipping, waiting) nếu muốn
        $validStatus = ['waiting', 'shipping', 'completed'];

        // 1) Tổng doanh thu (tất cả phương thức)
        $totalRevenue = (float) Order::whereIn('status', $validStatus)->sum('total_amount');

        // 2) Tổng số đơn hàng
        $totalOrders = Order::whereIn('status', $validStatus)->count();

        // 3) Tổng số khách hàng
        $totalCustomers = DB::table('users')->where('role', 'customer')->count();

        // 4) Doanh thu theo danh mục
        $categoryRevenue = DB::table('order_details')
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereIn('orders.status', $validStatus)
            ->select(
                'products.category_id',
                DB::raw('SUM(order_details.price * order_details.quantity) AS total_revenue'),
                DB::raw('SUM(order_details.quantity) AS total_qty')
            )
            ->groupBy('products.category_id')
            ->orderByDesc('total_revenue')
            ->get()
            ->map(fn($r) => (array)$r) // ép sang array thuần để JS dễ đọc
            ->toArray();

        // Doanh thu theo ngày (30 ngày gần nhất)
        $startDay = now()->subDays(29)->startOfDay();
        $endDay = now()->endOfDay();

        $byDate = Order::whereIn('status', $validStatus)
            ->whereBetween('created_at', [$startDay, $endDay])
            ->selectRaw('DATE(created_at) AS date, SUM(total_amount) AS total_revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total_revenue', 'date')
            ->toArray();

        $revenueByDate = [];
        for ($i = 0; $i < 30; $i++) {
            $d = $startDay->copy()->addDays($i)->toDateString();
            $revenueByDate[] = [
                'date' => $d,
                'total_revenue' => isset($byDate[$d]) ? (float)$byDate[$d] : 0
            ];
        }

        // Doanh thu theo tháng (12 tháng gần nhất)
        $startMonth = now()->subMonths(11)->startOfMonth();
        $byMonth = Order::whereIn('status', $validStatus)
            ->where('created_at', '>=', $startMonth)
            ->selectRaw('DATE_FORMAT(created_at,"%Y-%m") AS month, SUM(total_amount) AS total_revenue')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total_revenue', 'month')
            ->toArray();

        $revenueByMonth = [];
        for ($i = 0; $i < 12; $i++) {
            $m = $startMonth->copy()->addMonths($i);
            $key = $m->format('Y-m');
            $revenueByMonth[] = [
                'month' => $key,
                'total_revenue' => isset($byMonth[$key]) ? (float)$byMonth[$key] : 0
            ];
        }

        // Doanh thu theo năm (5 năm gần nhất)
        $startYear = now()->subYears(4)->startOfYear();
        $byYear = Order::whereIn('status', $validStatus)
            ->where('created_at', '>=', $startYear)
            ->selectRaw('YEAR(created_at) AS year, SUM(total_amount) AS total_revenue')
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('total_revenue', 'year')
            ->toArray();

        $revenueByYear = [];
        for ($i = 0; $i < 5; $i++) {
            $y = $startYear->copy()->addYears($i)->year;
            $revenueByYear[] = [
                'year' => $y,
                'total_revenue' => isset($byYear[$y]) ? (float)$byYear[$y] : 0
            ];
        }

        // Lấy danh mục name + id để JS map
        $categoriesMap = DB::table('categories')->pluck('name', 'id')->toArray();

        return view('admin.reports.index', compact(
            'totalRevenue',
            'totalOrders',
            'totalCustomers',
            'categoryRevenue',
            'revenueByDate',
            'revenueByMonth',
            'revenueByYear',
            'categoriesMap'
        ));
    }

    public function export(Request $request)
    {
        $type = $request->query('type', 'all'); // mặc định xuất tất cả
        $validStatus = ['waiting', 'shipping', 'completed'];

        $reports = [];

        // Doanh thu theo danh mục
        $categoryRevenue = DB::table('order_details')
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereIn('orders.status', $validStatus)
            ->select('products.category_id', DB::raw('SUM(order_details.price * order_details.quantity) AS total_revenue'))
            ->groupBy('products.category_id')
            ->orderByDesc('total_revenue')
            ->get();

        // lấy tên danh mục
        $categoryRevenue = $categoryRevenue->map(function ($r) {
            $cat = DB::table('categories')->find($r->category_id);
            return [
                'category' => $cat?->name ?? "Danh mục #{$r->category_id}",
                'total_revenue' => $r->total_revenue,
            ];
        });

        $reports['category'] = [
            'title' => 'Doanh thu theo danh mục',
            'headers' => ['Danh mục', 'Doanh thu (VNĐ)'],
            'rows' => $categoryRevenue,
        ];

        // Doanh thu theo ngày (30 ngày gần nhất)
        $byDate = Order::whereIn('status', $validStatus)
            ->whereBetween('created_at', [now()->subDays(29)->startOfDay(), now()->endOfDay()])
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total_revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $reports['day'] = [
            'title' => 'Doanh thu theo ngày',
            'headers' => ['Ngày', 'Doanh thu (VNĐ)'],
            'rows' => $byDate->map(fn($r) => [
                'date' => $r->date,
                'total_revenue' => $r->total_revenue,
            ]),
        ];

        // Doanh thu theo tháng (12 tháng gần nhất)
        $byMonth = Order::whereIn('status', $validStatus)
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->selectRaw('DATE_FORMAT(created_at,"%Y-%m") as month, SUM(total_amount) as total_revenue')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $reports['month'] = [
            'title' => 'Doanh thu theo tháng',
            'headers' => ['Tháng', 'Doanh thu (VNĐ)'],
            'rows' => $byMonth->map(fn($r) => [
                'month' => $r->month,
                'total_revenue' => $r->total_revenue,
            ]),
        ];

        // Doanh thu theo năm (5 năm gần nhất)
        $byYear = Order::whereIn('status', $validStatus)
            ->where('created_at', '>=', now()->subYears(4)->startOfYear())
            ->selectRaw('YEAR(created_at) as year, SUM(total_amount) as total_revenue')
            ->groupBy('year')
            ->orderBy('year')
            ->get();

        $reports['year'] = [
            'title' => 'Doanh thu theo năm',
            'headers' => ['Năm', 'Doanh thu (VNĐ)'],
            'rows' => $byYear->map(fn($r) => [
                'year' => $r->year,
                'total_revenue' => $r->total_revenue,
            ]),
        ];

        // nếu truyền type cụ thể thì chỉ xuất 1
        if ($type !== 'all' && isset($reports[$type])) {
            $reports = [$type => $reports[$type]];
        }

        $timestamp = now()->format('Hi_dmy');
        $fileName = "reportHMADE_{$timestamp}.pdf";

        $pdf = Pdf::loadView('admin.reports.export_pdf', compact('reports'))
            ->setPaper('a4', 'portrait');

        return $pdf->download($fileName);
    }
}
