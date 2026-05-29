<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id', 
        'product_id', 
        'quantity', 
        'size', 
        'price'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function getSubtotalAttribute()
    {
        $price = $this->price ?? $this->product->price;
        return $price * $this->quantity;
    }
}