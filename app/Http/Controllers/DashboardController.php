<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $collectionIds = $user->collections()->pluck('id');

        $entriesCount = Entry::whereIn('collection_id', $collectionIds)->count();
        $publishedCount = $user->collections()->where('status', 'published')->count();
        $avgQuality = round((float) $user->collections()->whereNotNull('quality_score')->avg('quality_score'), 2);

        $stats = [
            'balance' => $user->balance(),
            'entries' => $entriesCount,
            'published' => $publishedCount,
            'quality' => $avgQuality,
        ];

        $chart = $this->monthlyEntries($collectionIds);

        $activities = $user->activities()->latest()->take(6)->get();

        return view('dashboard', compact('stats', 'chart', 'activities'));
    }

    private function monthlyEntries($collectionIds): array
    {
        $start = Carbon::now()->startOfMonth()->subMonths(11);

        $counts = Entry::whereIn('collection_id', $collectionIds)
            ->where('created_at', '>=', $start)
            ->get()
            ->groupBy(fn(Entry $e) => $e->created_at->format('Y-m'))
            ->map->count();

        $labels = [];
        $values = [];

        for ($i = 0; $i < 12; $i++) {
            $month = $start->copy()->addMonths($i);
            $labels[] = $month->format('M');
            $values[] = (int) ($counts[$month->format('Y-m')] ?? 0);
        }

        return ['labels' => $labels, 'values' => $values, 'max' => max(1, max($values))];
    }
}
