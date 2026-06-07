<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index() {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    public function add(Request $request, $id) {
        $product = Product::findOrFail($id);
        $quantity = (int) $request->input('quantity', 1);
        $quantity = $quantity > 0 ? $quantity : 1;

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "price" => $product->discounted_price,
                "original_price" => $product->price,
                "quantity" => $quantity,
                "image" => $product->image,
                "discount_percentage" => $product->discount_percentage,
            ];
        }

        session()->put('cart', $cart);

        $totalQuantity = collect($cart)->sum('quantity');
        // If this was a "buy now" action, redirect to checkout immediately
        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout');
        }

        return back()->with('success', "Produk ditambahkan ke keranjang ({$quantity}) — total di keranjang: {$totalQuantity}.");
    }

    public function remove($id) {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return back();
    }

    public function checkout() {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect('/cart');
        }

        $text = "Halo, saya [Nama] ingin pesan:\n";
        $total = 0;
        foreach ($cart as $id => $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $text .= "- {$item['name']} x{$item['quantity']} = Rp " . number_format($subtotal, 0, ',', '.') . "\n";
            $total += $subtotal;
        }
        $text .= "Total: Rp " . number_format($total, 0, ',', '.') . "\n";
        // Clear cart after checkout
        session()->forget('cart');

        return redirect("https://wa.me/62882006043168?text=" . urlencode($text));
    }
}