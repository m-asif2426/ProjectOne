<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // Active Categories uthao
        $categories = Cache::remember('home_categories', 3600, function () {
            return Category::where('is_active', true)->take(6)->get();
        });

        // Wo products jo "Featured" mark kiye gaye hain
        $featuredProducts = Cache::remember('home_featured_products', 3600, function () {
            return Product::with('category')->where('is_featured', true)
                                       ->where('is_active', true)
                                       ->take(8)
                                       ->get();
        });

        // New Arrivals (Latest Products)
        $newArrivals = Cache::remember('home_new_arrivals', 3600, function () {
            return Product::with('category')->where('is_active', true)
                                  ->latest()
                                  ->take(8)
                                  ->get();
        });

        // Trending Products
        $trendingProducts = Cache::remember('home_trending_products', 3600, function () {
            return Product::with('category')->where('is_trending', true)
                                       ->where('is_active', true)
                                       ->take(4)
                                       ->get();
        });

        return view('welcome', compact('categories', 'featuredProducts', 'newArrivals', 'trendingProducts'));
    }
    // ... Upar wale functions wese hi rahenge ...

    // 1. My Orders Page
    public function myOrders()
    {
        // Sirf us user ke orders lao jo abhi login hai
        $orders = \App\Models\Order::where('user_id', \Illuminate\Support\Facades\Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('my_orders', compact('orders'));
    }

    // 2. Order Details (Agar user specific order dekhna chahe)
    public function viewOrder($id)
    {
        $order = \App\Models\Order::where('user_id', \Illuminate\Support\Facades\Auth::id())
                        ->where('id', $id)
                        ->with('items')
                        ->firstOrFail();

        return view('view_order', compact('order'));
    }
}