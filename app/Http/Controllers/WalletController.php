<?php

namespace App\Http\Controllers;

use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $earned = (int) $user->transactions()->where('direction', 'credit')->where('status', 'success')->sum('amount');
        $spent = (int) $user->transactions()->where('direction', 'debit')->where('status', 'success')->sum('amount');

        $methods = $user->paymentMethods()->latest()->get();
        $transactions = $user->transactions()->latest()->take(6)->get();

        return view('wallet.index', [
            'balance' => $user->balance(),
            'earned' => $earned,
            'spent' => $spent,
            'methods' => $methods,
            'transactions' => $transactions,
        ]);
    }

    public function topup(Request $request, WalletService $wallet)
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:'.config('datacore.min_topup'), 'max:'.config('datacore.max_topup')],
            'method' => ['required', 'string'],
            'payment_method_id' => ['nullable', 'exists:payment_methods,id'],
        ]);

        $wallet->credit(Auth::user(), (int) $data['amount'], 'topup', [
            'payment_method_id' => $data['payment_method_id'] ?? null,
            'description' => 'Top-up via '.$data['method'],
            'activity' => 'Wallet topped up with Rp '.number_format($data['amount'], 0, ',', '.'),
        ]);

        return redirect()->route('wallet.index')
            ->with('success', 'Rp '.number_format($data['amount'], 0, ',', '.').' added to your wallet.');
    }
}
