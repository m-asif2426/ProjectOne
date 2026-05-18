<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; 
use App\Models\Category; // <--- YEH LINE ZAROORI HAI

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // 1. Query Start Karein
        $query = Product::where('is_active', true);

        // 2. Search Logic Check Karein
        if ($request->has('search') && $request->search != null) {
            $searchTerm = $request->search;
            
            // Naam ya Description mein dhoondo
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('short_description', 'LIKE', "%{$searchTerm}%");
            });
        }

        // 3. Products Fetch Karein (Pagination ke sath)
        $products = $query->with('category')->latest()->paginate(9); 
    
        // 4. Categories bhi uthao (Sidebar ke liye)
        $categories = Category::withCount('products')->get(); 
    
        return view('shop', compact('products', 'categories'));
    }
    

    public function show($id)
    {
        $product = Product::findOrFail($id);
        
        // Product detail page par bhi categories dikhani hain to yahan bhi add karein
        $categories = Category::withCount('products')->get();

        return view('product_details', compact('product', 'categories'));
    }

    // Is function ko ShopController class ke andar paste karein

   // 1. WOMEN PAGE LOGIC
   public function womenPage()
   {
       $products = Product::with('category')->whereHas('category', function($q){
           // Ya to category ka naam 'Women' ho
           $q->where('name', 'Women')
             // Ya phir us category ka Parent 'Women' ho (e.g., Unstitched -> Women)
             ->orWhereHas('parent', function($p){
                 $p->where('name', 'Women');
             });
       })->where('is_active', true)->paginate(12);

       return view('women', compact('products'));
   }

   // 2. MEN PAGE LOGIC
   public function menPage()
   {
       $products = Product::with('category')->whereHas('category', function($q){
           $q->where('name', 'Men')
             ->orWhereHas('parent', function($p){
                 $p->where('name', 'Men');
             });
       })->where('is_active', true)->paginate(12);

       return view('men', compact('products'));
   }

   // 3. KIDS PAGE LOGIC
   public function kidsPage()
   {
       $products = Product::with('category')->whereHas('category', function($q){
           $q->where('name', 'Kids')
             ->orWhereHas('parent', function($p){
                 $p->where('name', 'Kids');
             });
       })->where('is_active', true)->paginate(12);

       return view('kids', compact('products'));
   }
}