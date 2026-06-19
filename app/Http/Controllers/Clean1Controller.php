<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Collection;
use App\Services\CleaningService;
use Illuminate\Support\Facades\Auth;
use Throwable;

class Clean1Controller extends Controller
{
    public function __invoke(Collection $collection, CleaningService $cleaning)
    {
        abort_unless($collection->user_id === Auth::id(), 403);

        try {
            $payload = $cleaning->process($collection, 'clean1');
            $cleaning->apply($collection, $payload, 'clean1');
        } catch (Throwable $e) {
            return back()->with('error', 'Clean 1 failed: '.$e->getMessage());
        }

        $rows = $cleaning->rowCount($payload);
        $score = $payload['report']['quality']['final_quality_score'] ?? null;

        Activity::log(Auth::id(), 'cleaning', 'Clean 1 complete', $collection->title.' — '.$rows.' rows refined.');

        return back()->with('success', 'Clean 1 complete — '.$rows.' rows refined'.($score !== null ? ', quality score '.$score.'.' : '.'));
    }
}
