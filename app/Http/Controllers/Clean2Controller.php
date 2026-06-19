<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientBalanceException;
use App\Models\Collection;
use App\Services\CleaningService;
use App\Services\WalletService;
use Illuminate\Support\Facades\Auth;
use Throwable;

class Clean2Controller extends Controller
{
    public function __invoke(Collection $collection, CleaningService $cleaning, WalletService $wallet)
    {
        abort_unless($collection->user_id === Auth::id(), 403);

        $user = Auth::user();
        $fee = (int) config('datacore.clean2_fee');

        if ($user->balance() < $fee) {
            return redirect()->route('wallet.index')
                ->with('error', 'Clean 2 costs Rp '.number_format($fee, 0, ',', '.').'. Please top up your wallet first.');
        }

        try {
            $payload = $cleaning->process($collection, 'clean2');
        } catch (Throwable $e) {
            return back()->with('error', 'Clean 2 failed: '.$e->getMessage());
        }

        try {
            $wallet->debit($user, $fee, 'payment', [
                'collection_id' => $collection->id,
                'description' => 'Clean 2 premium refine — '.$collection->title,
                'activity' => 'Clean 2 purchased for '.$collection->title,
            ]);
        } catch (InsufficientBalanceException $e) {
            return redirect()->route('wallet.index')->with('error', $e->getMessage());
        }

        $cleaning->apply($collection, $payload, 'clean2');

        $rows = $cleaning->rowCount($payload);
        $score = $payload['report']['quality']['final_quality_score'] ?? null;

        return back()->with('success', 'Clean 2 complete — '.$rows.' rows fully refined'.($score !== null ? ', quality score '.$score : '').'. Rp '.number_format($fee, 0, ',', '.').' was charged.');
    }
}
