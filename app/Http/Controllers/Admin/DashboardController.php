<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalTransactions = Transaction::count();
        $totalCustomers = User::where('role', '!=', 'admin')->count();
        $totalRevenue = Transaction::where('status', 'completed')->sum('total_amount');
        $recentTransactions = Transaction::with('user')->orderBy('created_at', 'desc')->limit(5)->get();
        
        return view('admin.dashboard', compact(
            'totalProducts', 'totalTransactions', 'totalCustomers', 
            'totalRevenue', 'recentTransactions'
        ));
    }
}