<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->get();
        
        return view('wishlist.index', compact('wishlists'));
    }
    
    public function toggle(Product $product)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();
        
        if ($wishlist) {
            $wishlist->delete();
            $isWishlisted = false;
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ]);
            $isWishlisted = true;
        }
        
        if (request()->ajax()) {
            return response()->json(['wishlisted' => $isWishlisted]);
        }
        
        return back();
    }
}