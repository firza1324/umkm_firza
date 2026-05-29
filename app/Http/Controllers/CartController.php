<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Menampilkan halaman keranjang
     */
    public function index()
    {
        if (Auth::check()) {
            // User login: ambil dari database
            $carts = Cart::with('product')
                ->where('user_id', Auth::id())
                ->get();
        } else {
            // Guest: ambil dari session
            $carts = collect(session()->get('cart', []));
            $carts = $carts->map(function ($item, $key) {
                $product = Product::find($item['id']);
                return (object)[
                    'id' => $key,
                    'product' => $product,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'size' => $item['size'] ?? '50ml',
                    'price' => $item['price']
                ];
            });
        }
        
        $total = $carts->sum(function($cart) {
            $price = isset($cart->price) ? $cart->price : ($cart->product->price ?? 0);
            return $price * $cart->quantity;
        });
        
        return view('cart.index', compact('carts', 'total'));
    }
    
    /**
     * Menambahkan produk ke keranjang (support AJAX)
     */
    public function add(Product $product, Request $request)
    {
        $quantity = $request->quantity ?? 1;
        $size = $request->size ?? '50ml';
        $price = $request->price ?? $product->price;
        
        if (Auth::check()) {
            // User login: simpan ke database
            $cart = Cart::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->where('size', $size)
                ->first();
                
            if ($cart) {
                $cart->quantity += $quantity;
                $cart->save();
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'size' => $size,
                    'price' => $price
                ]);
            }
            
            $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');
        } else {
            // Guest: simpan ke session
            $cart = session()->get('cart', []);
            $itemId = $product->id . '_' . $size;
            
            if (isset($cart[$itemId])) {
                $cart[$itemId]['quantity'] += $quantity;
            } else {
                $cart[$itemId] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $price,
                    'size' => $size,
                    'quantity' => $quantity,
                    'image' => $product->image
                ];
            }
            
            session()->put('cart', $cart);
            $cartCount = array_sum(array_column($cart, 'quantity'));
        }
        
        // Jika request AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk ditambahkan ke keranjang!',
                'cart_count' => $cartCount,
                'cart_total' => $this->getCartTotal()
            ]);
        }
        
        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang');
    }
    
    /**
     * Update quantity produk di keranjang
     */
    public function update(Cart $cart, Request $request)
    {
        if (Auth::check() && $cart->user_id != Auth::id()) {
            abort(403);
        }
        
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);
        
        if (Auth::check()) {
            $cart->update(['quantity' => $request->quantity]);
        } else {
            // Update session cart
            $sessionCart = session()->get('cart', []);
            $itemId = $cart->id; // id dari parameter
            if (isset($sessionCart[$itemId])) {
                $sessionCart[$itemId]['quantity'] = $request->quantity;
                session()->put('cart', $sessionCart);
            }
        }
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Keranjang diupdate',
                'cart_total' => $this->getCartTotal()
            ]);
        }
        
        return redirect()->route('cart.index')->with('success', 'Keranjang diupdate');
    }
    
    /**
     * Menghapus produk dari keranjang
     */
    public function remove(Cart $cart, Request $request)
    {
        if (Auth::check()) {
            if ($cart->user_id != Auth::id()) {
                abort(403);
            }
            $cart->delete();
        } else {
            // Hapus dari session cart
            $sessionCart = session()->get('cart', []);
            $itemId = $cart->id;
            if (isset($sessionCart[$itemId])) {
                unset($sessionCart[$itemId]);
                session()->put('cart', $sessionCart);
            }
        }
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk dihapus dari keranjang',
                'cart_count' => $this->getCartCount(),
                'cart_total' => $this->getCartTotal()
            ]);
        }
        
        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang');
    }
    
    /**
     * Menghitung total keranjang
     */
    private function getCartTotal()
    {
        if (Auth::check()) {
            $carts = Cart::where('user_id', Auth::id())->get();
            return $carts->sum(function($cart) {
                return ($cart->price ?? $cart->product->price) * $cart->quantity;
            });
        } else {
            $cart = session()->get('cart', []);
            return array_sum(array_map(function($item) {
                return $item['price'] * $item['quantity'];
            }, $cart));
        }
    }
    
    /**
     * Menghitung jumlah item di keranjang
     */
    private function getCartCount()
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())->sum('quantity');
        } else {
            $cart = session()->get('cart', []);
            return array_sum(array_column($cart, 'quantity'));
        }
    }
}