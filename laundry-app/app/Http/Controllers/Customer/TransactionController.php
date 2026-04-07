<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $customer = Auth::guard('customer')->user();

        $transactions = Transaction::with('items')
            ->where('customer_id', $customer->id)
            ->latest()
            ->paginate(10);

        return view('customer.transactions.index', compact('transactions'));
    }
}
