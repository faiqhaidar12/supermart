<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\CartItem;

class CartController extends Controller
{
    public function addToCart(Request $request, Product $product)
    {
        $sessionId = $request->session()->getId();

        if ($product->stock <= 0) {
            return response()->json(['message' => 'Stock habis'], 400);
        }

        $cartItem = CartItem::where('session_id', $sessionId)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            if ($product->stock < 1) {
                return response()->json(['message' => 'stok tidak mencukupi'], 400);
            }
            $cartItem->increment('qty', 1);
        } else {
            $cartItem = CartItem::create([
                'session_id' => $sessionId,
                'product_id' => $product->id,
                'qty' => 1
            ]);
        }

        // decrease product stock
        $product->decrement('stock', 1);

        return response()->json($cartItem->load('product'));
    }

    public function index(Request $request)
    {
        $sessionId = $request->session()->getId();
        $items = CartItem::with('product')->where('session_id', $sessionId)->get();

        $subtotal = $items->sum(function ($i) {
            return $i->qty * $i->product->price;
        });

        $grandTotal = $subtotal + 19000;

        return response()->json([
            'items' => $items,
            'subtotal' => $subtotal,
            'grand_total' => $grandTotal,
        ]);
    }

    public function plus(Request $request, CartItem $cartItem)
    {
        $product = $cartItem->product;

        if ($product->stock < 1) {
            return response()->json(['message' => 'stok tidak mencukupi'], 400);
        }

        $cartItem->increment('qty', 1);
        $product->decrement('stock', 1);

        return response()->json($cartItem->load('product'));
    }

    public function minus(Request $request, CartItem $cartItem)
    {
        if ($cartItem->qty <= 1) {
            $product = $cartItem->product;
            $product->increment('stock', 1 * $cartItem->qty);
            $cartItem->delete();
            return response()->json(['message' => 'item removed']);
        }
        $cartItem->decrement('qty', 1);
        $cartItem->product->increment('stock', 1);

        return response()->json($cartItem->load('product'));
    }

    public function discard(Request $request, CartItem $cartItem)
    {
        $product = $cartItem->product;
        $product->increment('stock', $cartItem->qty);
        $cartItem->delete();
        return response()->json(['message' => 'deleted']);
    }

    public function checkout(Request $request)
    {
        $sessionId = $request->session()->getId();
        CartItem::where('session_id', $sessionId)->delete();
        return response()->json(['message' => 'checkout success']);
    }
}
