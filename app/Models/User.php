<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'role', 
        'phone', 
        'address',
        'avatar'
    ];

    protected $hidden = [
        'password', 
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ==================== RELASI ====================
    
    /**
     * Relasi ke Cart (keranjang belanja)
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Relasi ke Transaction (transaksi)
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Relasi ke Wishlist (daftar favorit)
     */
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Relasi ke Product melalui Wishlist (produk favorit)
     */
    public function wishlistedProducts()
    {
        return $this->belongsToMany(Product::class, 'wishlists');
    }

    // ==================== METHOD CEK ====================
    
    /**
     * Cek apakah user adalah admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user sudah login
     */
    public function isLoggedIn()
    {
        return !is_null($this->id);
    }

    /**
     * Cek apakah produk sudah di-wishlist oleh user ini
     */
    public function isWishlisted($productId)
    {
        return $this->wishlists()->where('product_id', $productId)->exists();
    }

    // ==================== ACCESSORS ====================
    
    /**
     * Get user avatar URL
     */
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar && \Storage::disk('public')->exists($this->avatar)) {
            return \Storage::url($this->avatar);
        }
        
        // Avatar default berdasarkan nama
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=9c6cc5&color=fff&size=100';
    }

    /**
     * Get formatted phone number
     */
    public function getFormattedPhoneAttribute()
    {
        if (!$this->phone) {
            return '-';
        }
        
        // Format: 0812-3456-7890
        if (strlen($this->phone) == 12) {
            return substr($this->phone, 0, 4) . '-' . substr($this->phone, 4, 4) . '-' . substr($this->phone, 8);
        }
        
        return $this->phone;
    }

    // ==================== SCOPES ====================
    
    /**
     * Scope untuk mengambil hanya user biasa (bukan admin)
     */
    public function scopeCustomers($query)
    {
        return $query->where('role', '!=', 'admin');
    }

    /**
     * Scope untuk mengambil hanya admin
     */
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    /**
     * Scope untuk user yang aktif (sudah verifikasi email)
     */
    public function scopeActive($query)
    {
        return $query->whereNotNull('email_verified_at');
    }
}