<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Show all cart items
    public function index()
    {
        $cartItems = CartItem::with('product')->where('user_id', Auth::id())->get();
        return view('dashboard.cart.index', compact('cartItems'));
    }

    // Add product to cart
    public function add(Request $request)
    {
        $cartItem = CartItem::updateOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $request->product_id],
            ['quantity' => $request->quantity ?? 1]
        );
        return back()->with('success', 'Product added to cart!');
    }

    // Remove product from cart
    public function remove(Request $request)
    {
        CartItem::where('user_id', Auth::id())
                ->where('product_id', $request->product_id)
                ->delete();
        return back()->with('success', 'Product removed!');
    }

    // Update quantity of product in cart
    public function update(Request $request)
    {
        $cartItem = CartItem::where('user_id', Auth::id())
                            ->where('product_id', $request->product_id)
                            ->first();
        if($cartItem) {
            $cartItem->quantity = $request->quantity;
            $cartItem->save();
        }
        return back()->with('success', 'Cart updated!');
    }
}
