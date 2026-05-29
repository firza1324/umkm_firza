<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        Log::info('Checkout index accessed by user: ' . Auth::id());
        
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();
            
        if ($carts->isEmpty()) {
            Log::warning('Cart is empty for user: ' . Auth::id());
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong');
        }
        
        $user = Auth::user();
        
        $subtotal = $carts->sum(function($cart) {
            return $cart->price * $cart->quantity;
        });
        
        $shippingMethods = [
            ['value' => 'regular', 'name' => 'Reguler (7-14 hari)', 'cost' => 20000],
            ['value' => 'express', 'name' => 'Express (3-5 hari)', 'cost' => 50000],
            ['value' => 'same_day', 'name' => 'Same Day (Jabodetabek)', 'cost' => 100000],
        ];
        
        $paymentMethods = [
            ['value' => 'bank_transfer', 'name' => 'Transfer Bank (BCA/Mandiri/BRI)'],
            ['value' => 'qris', 'name' => 'QRIS (GoPay, OVO, Dana)'],
            ['value' => 'cod', 'name' => 'COD (Bayar di Tempat)'],
        ];
        
        return view('checkout.index', compact('carts', 'subtotal', 'shippingMethods', 'paymentMethods', 'user'));
    }
    
    public function process(Request $request)
    {
        // Log awal
        Log::info('=== CHECKOUT PROCESS STARTED ===');
        Log::info('User ID: ' . Auth::id());
        Log::info('Request method: ' . $request->method());
        Log::info('Request URL: ' . $request->fullUrl());
        Log::info('Request data: ', $request->all());
        
        // Validasi input
        $validated = $request->validate([
            'shipping_method' => 'required|in:regular,express,same_day',
            'payment_method' => 'required|in:bank_transfer,qris,cod',
            'shipping_address' => 'required|min:3',
            'phone' => 'required|string|min:8|max:15',
            'notes' => 'nullable|string',
        ]);
        
        Log::info('Validation passed', $validated);
        
        // Ambil data keranjang
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();
            
        Log::info('Cart items count: ' . $carts->count());
        
        if ($carts->isEmpty()) {
            Log::warning('Cart is empty after validation');
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong');
        }
        
        // Tampilkan detail keranjang untuk debug
        foreach ($carts as $cart) {
            Log::info('Cart item - Product ID: ' . $cart->product_id . 
                      ', Name: ' . $cart->product->name . 
                      ', Qty: ' . $cart->quantity . 
                      ', Price: ' . $cart->price . 
                      ', Size: ' . $cart->size);
        }
        
        // Hitung subtotal
        $subtotal = $carts->sum(function($cart) {
            return $cart->price * $cart->quantity;
        });
        Log::info('Subtotal: ' . $subtotal);
        
        // Hitung biaya pengiriman
        $shippingCosts = [
            'regular' => 20000,
            'express' => 50000,
            'same_day' => 100000,
        ];
        
        $shippingCost = $shippingCosts[$request->shipping_method] ?? 20000;
        $totalAmount = $subtotal + $shippingCost;
        Log::info('Shipping cost: ' . $shippingCost . ', Total amount: ' . $totalAmount);
        
        // Nama metode pengiriman
        $shippingMethodNames = [
            'regular' => 'Reguler (7-14 hari)',
            'express' => 'Express (3-5 hari)',
            'same_day' => 'Same Day (Jabodetabek)',
        ];
        $shippingMethodName = $shippingMethodNames[$request->shipping_method] ?? 'Reguler';
        
        // Nama metode pembayaran
        $paymentMethodNames = [
            'bank_transfer' => 'Transfer Bank',
            'qris' => 'QRIS',
            'cod' => 'COD (Bayar di Tempat)',
        ];
        $paymentMethodName = $paymentMethodNames[$request->payment_method] ?? 'Transfer Bank';
        
        // Generate invoice code (gunakan invoice_code, bukan invoice_number)
        $invoiceCode = 'INV/' . date('Ymd') . '/' . strtoupper(Str::random(8));
        Log::info('Invoice code: ' . $invoiceCode);
        
        DB::beginTransaction();
        
        try {
            // Simpan transaksi - gunakan invoice_code
            Log::info('Creating transaction...');
            $transaction = Transaction::create([
                'invoice_code' => $invoiceCode,  // ← INI YANG BENAR
                'user_id' => Auth::id(),
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
                'notes' => $request->notes,
                'status' => 'pending',
            ]);
            
            if (!$transaction) {
                throw new \Exception('Failed to create transaction');
            }
            
            Log::info('Transaction created with ID: ' . $transaction->id);
            
            // Simpan detail transaksi
            $detailCount = 0;
            foreach ($carts as $cart) {
                Log::info('Creating detail for product: ' . $cart->product_id . ', qty: ' . $cart->quantity);
                $detail = TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $cart->product_id,
                    'quantity' => $cart->quantity,
                    'size' => $cart->size,
                    'price' => $cart->price,
                    'subtotal' => $cart->price * $cart->quantity,
                ]);
                
                if (!$detail) {
                    throw new \Exception('Failed to create transaction detail for product: ' . $cart->product_id);
                }
                $detailCount++;
            }
            Log::info('Created ' . $detailCount . ' transaction details');
            
            // Kosongkan keranjang
            $deleted = Cart::where('user_id', Auth::id())->delete();
            Log::info('Cart cleared, deleted ' . $deleted . ' items');
            
            DB::commit();
            Log::info('=== CHECKOUT COMPLETED SUCCESSFULLY ===');
            
            // Pesan sukses
            $successMessage = "✅ Pesanan Berhasil Dibuat!\n\n" .
                "📦 Pesanan Anda telah kami terima.\n" .
                "💰 Total Pembayaran: Rp " . number_format($totalAmount, 0, ',', '.') . "\n" .
                "🚚 Metode Pengiriman: " . $shippingMethodName . "\n" .
                "💳 Metode Pembayaran: " . $paymentMethodName . "\n\n" .
                "Silakan selesaikan pembayaran sesuai instruksi.";
            
            return redirect()->route('invoice.show', $transaction)
                ->with('success', $successMessage)
                ->with('order_status', 'pending')
                ->with('waiting_payment', true)
                ->with('total_amount', $totalAmount)
                ->with('shipping_method', $shippingMethodName)
                ->with('payment_method_name', $paymentMethodName);
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('=== CHECKOUT ERROR ===');
            Log::error('Error message: ' . $e->getMessage());
            Log::error('Error file: ' . $e->getFile());
            Log::error('Error line: ' . $e->getLine());
            Log::error('Error trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}