<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        // 6 sản phẩm ngẫu nhiên
        $sanPhams = Product::inRandomOrder()->take(6)->get();

        // 12 sản phẩm giảm giá cao nhất cho Flash Sale
        $flashSaleProducts = Product::select('*')
            ->selectRaw('(price - sale_price) / price * 100 as discount_percentage')
            ->orderByDesc('discount_percentage')
            ->take(12)
            ->get();
        $tabs = $flashSaleProducts->chunk(4);

        // 6 danh mục ngẫu nhiên
        $categories = Category::inRandomOrder()->take(6)->get();
        foreach ($categories as $category) {
            $productImage = Product::where('category_id', $category->id)
                ->inRandomOrder()
                ->value('image');
            $category->image = $productImage ?? 'images/default.jpg';
        }

        // 5 top card
        $topCards = [
            [
                'image' => Product::where('created_at', '>=', Carbon::now()->subDays(30))
                    ->inRandomOrder()->value('image'),
                'title' => 'Sản phẩm mới',
                'query' => 'new'
            ],
            [
                'image' => Product::where('sold_count', '>', $threshold = Product::max('sold_count') * 0.5)
                    ->inRandomOrder()->value('image'),
                'title' => 'Top bán chạy',
                'query' => 'top sale'
            ],
            [
                'image' => Product::whereIn('material', ['Vải', 'Cotton', 'Jean'])
                    ->inRandomOrder()->value('image'),
                'title' => 'Top sản phẩm vải lanh',
                'query' => 'vải lanh'
            ],
            [
                'image' => Product::where('material', 'Gốm')
                    ->inRandomOrder()->value('image'),
                'title' => 'Top đồ dùng bằng gốm',
                'query' => 'gốm'
            ],
            [
                'image' => Product::whereIn('material', ['Sáp ong', 'Thảo mộc', 'Da bò', 'Gỗ'])
                    ->inRandomOrder()->value('image'),
                'title' => 'Top đồ dùng từ thiên nhiên',
                'query' => 'thiên nhiên'
            ],
        ];
        return view('welcome', compact('sanPhams', 'tabs', 'categories', 'topCards'));
    }
}
