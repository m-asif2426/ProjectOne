<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // Cart Page dikhao
    public function index()
    {
        $cart = session()->get('cart', []);
        
        // Total Calculation
        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        return view('cart', compact('cart', 'total'));
    }

    // Product ko cart mein add karo
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1); // Agar quantity nahi aayi to 1 maano

        // Agar product pehle se cart mein hai, to sirf quantity barhao
        if(isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            // Agar nahi hai, to naya item daalo
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => $quantity,
                "price" => $product->sale_price ?? $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        
        // Wapis bhej do success message ke sath
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    // Product ko remove karo
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Product removed successfully');
        }
    }
}