<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class ClientProductsController extends Controller
{
    // Show all products
    public function clientProducts()
    {
        $products = Product::where('status', 'Published')->get();
        return view('client.products_payments', compact('products'));
    }

    // Add product to session cart with quantity
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = $request->quantity ?? 1;

        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "price" => $product->price,
                "quantity" => $quantity,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('client.products_payments')->with('success', 'Product added to cart!');
    }

    // Show checkout page
    public function checkout()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('client.checkout', compact('cart', 'total'));
    }

    // Confirm payment
    public function confirmPayment(Request $request)
    {
        $request->validate([
            'method' => 'required|in:cash,mtn_momo,airtel_money,card,bank_transfer',
        ]);

        $cart = session()->get('cart', []);
        if(empty($cart)) {
            return redirect()->route('client.products_payments')->with('error', 'Cart is empty!');
        }

        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Save payment
        Payment::create([
            'client_id' => Auth::id(),
            'plan' => 0,
            'method' => $request->method,
            'transaction_id' => 'TXN'.time(),
            'payment_amount' => $total,
            'status' => 'success',
            'paid_at' => now(),
        ]);

        session()->forget('cart');

        return redirect()->route('client.products_payments')->with('success', 'Payment successful!');
    }
     public function updateCart(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if(session()->has('cart') && isset(session('cart')[$id])) {
            $cart = session('cart');
            $cart[$id]['quantity'] = $request->quantity;
            session(['cart' => $cart]);
        }

        return redirect()->back()->with('success', 'Product quantity updated successfully!');
    }

    // Remove product from cart
    public function removeCart($id)
    {
        if(session()->has('cart') && isset(session('cart')[$id])) {
            $cart = session('cart');
            unset($cart[$id]);
            session(['cart' => $cart]);
        }

        return redirect()->back()->with('success', 'Product removed from cart!');
    }

}
