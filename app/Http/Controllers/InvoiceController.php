<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function show(Transaction $transaction)
    {
        if ($transaction->user_id != Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        
        $transaction->load('details.product', 'user');
        return view('invoice.show', compact('transaction'));
    }
    
    public function print(Transaction $transaction)
    {
        if ($transaction->user_id != Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        
        $transaction->load('details.product', 'user');
        
        $pdf = Pdf::loadView('invoice.print', compact('transaction'));
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('invoice-' . $transaction->invoice_code . '.pdf');
    }
}