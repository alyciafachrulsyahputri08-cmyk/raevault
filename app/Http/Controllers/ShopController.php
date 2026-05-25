<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'variants'])->latest()->take(8)->get();
        return view('welcome', compact('products'));
    }

    public function search(Request $request)
    {
        $q = $request->q;
        $products = Product::with(['category', 'variants'])
            ->where('name', 'LIKE', "%$q%")
            ->orWhereHas('category', function($query) use ($q) {
                $query->where('name', 'LIKE', "%$q%");
            })
            ->latest()
            ->paginate(12);
        
        return view('shop.search', compact('products', 'q'));
    }

    public function show($id)
    {
        $product = Product::with(['category', 'variants'])->findOrFail($id);
        return view('shop.show', compact('product'));
    }

    public function cart()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login untuk melihat keranjang.');
        }

        if (Auth::user()->isAdmin()) {
            return redirect('/')->with('error', 'Admin tidak dapat melakukan transaksi.');
        }

        $cart = Cart::with('items.variant.product')->firstOrCreate(['user_id' => Auth::id()]);
        return view('shop.cart', compact('cart'));
    }

    public function addToCart(Request $request, $variant_id)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if (Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Admin tidak diperbolehkan berbelanja.');
        }

        $variant = ProductVariant::findOrFail($variant_id);
        $qty = $request->qty ?? 1;

        if ($variant->stock < $qty) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_variant_id', $variant_id)
            ->first();

        if ($cartItem) {
            $cartItem->update(['qty' => $cartItem->qty + $qty]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_variant_id' => $variant_id,
                'qty' => $qty
            ]);
        }

        return redirect()->route('shop.cart')->with('success', 'Berhasil ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request, $id)
    {
        $cartItem = CartItem::findOrFail($id);
        $qty = $request->qty;

        if ($cartItem->variant->stock < $qty) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi.');
        }

        $cartItem->update(['qty' => $qty]);
        return redirect()->back()->with('success', 'Keranjang diperbarui.');
    }

    public function removeFromCart($id)
    {
        $cartItem = CartItem::findOrFail($id);
        $cartItem->delete();
        return redirect()->back()->with('success', 'Item dihapus dari keranjang.');
    }
}
