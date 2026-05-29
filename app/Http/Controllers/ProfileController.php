<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil user
     */
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }
    
    /**
     * Update profil user
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|min:6|confirmed',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        
        // Update name
        $user->name = $request->name;
        
        // Update phone
        if ($request->has('phone')) {
            $user->phone = $request->phone;
        }
        
        // Update address
        if ($request->has('address')) {
            $user->address = $request->address;
        }
        
        // Update password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        // Update avatar jika ada
        if ($request->hasFile('avatar')) {
            // Hapus avatar lama jika ada
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            
            // Upload avatar baru
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }
        
        $user->save();
        
        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui!');
    }
    
    /**
     * Menampilkan halaman ganti password
     */
    public function changePasswordForm()
    {
        return view('profile.change-password');
    }
    
    /**
     * Proses ganti password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);
        
        $user = Auth::user();
        
        // Cek current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah!']);
        }
        
        // Update password
        $user->password = Hash::make($request->password);
        $user->save();
        
        return redirect()->route('profile.index')->with('success', 'Password berhasil diubah!');
    }
    
    /**
     * Menampilkan riwayat transaksi user
     */
    public function transactions()
    {
        $transactions = Transaction::with('details.product')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('profile.transactions', compact('transactions'));
    }
    
    /**
     * Menampilkan detail transaksi
     */
    public function transactionDetail($id)
    {
        $transaction = Transaction::with('details.product')
            ->where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();
        
        return view('profile.transaction-detail', compact('transaction'));
    }
    
    /**
     * Menampilkan halaman edit profil
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }
    
    /**
     * Hapus akun user
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'password' => 'required',
        ]);
        
        // Cek password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password salah!']);
        }
        
        // Hapus avatar jika ada
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
        
        // Logout dan hapus akun
        Auth::logout();
        $user->delete();
        
        return redirect('/')->with('success', 'Akun berhasil dihapus.');
    }
    
    /**
     * Menampilkan halaman wishlist (jika ada fitur)
     */
    public function wishlist()
    {
        $user = Auth::user();
        $wishlists = $user->wishlists()->with('product')->get();
        
        return view('profile.wishlist', compact('wishlists'));
    }
    
    /**
     * Menampilkan halaman alamat pengiriman
     */
    public function addresses()
    {
        $user = Auth::user();
        $addresses = $user->addresses ?? collect();
        
        return view('profile.addresses', compact('addresses'));
    }
}