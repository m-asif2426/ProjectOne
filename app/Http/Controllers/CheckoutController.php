<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem; // Make sure ye model bana ho
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    // 1. Checkout Form Dikhana
    public function index()
    {
        $cart = session()->get('cart');
        
        // Agar cart khali hai to wapis bhej do
        if(!$cart || count($cart) == 0) {
            return redirect()->route('shop')->with('error', 'Your cart is empty!');
        }

        return view('checkout');
    }

    // 2. Order Database mein Save karna
    public function placeOrder(Request $request)
    {
        // Validation
        $request->validate([
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'postal_code' => 'required',
        ]);

        $cart = session()->get('cart');
        $totalAmount = 0;

        // Total calculate karein
        foreach($cart as $id => $details) {
            $totalAmount += $details['price'] * $details['quantity'];
        }

        // 1. Order Table mein entry
        $order = Order::create([
            'user_id' => Auth::id(), // Logged in user ki ID
            'name' => Auth::user()->name, // User ka naam
            'email' => Auth::user()->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'total_amount' => $totalAmount,
            'status' => 'pending', // Shuru mein status pending hoga
        ]);

        // 2. Order Items Table mein entry (Har product ko save karein)
        foreach($cart as $id => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'product_name' => $details['name'],
                'price' => $details['price'],
                'quantity' => $details['quantity'],
                
            ]);
        }

        // 3. Cart Khali karein
        Session::forget('cart');

        // 4. Thank You page par bhej dein
        return redirect()->route('thankyou')->with('success', 'Order placed successfully!');
    }
}