<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Collection;
use App\Models\Entry;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EntryController extends Controller
{
    public function create(Collection $collection)
    {
        abort_unless($collection->status === 'published', 404);
        $collection->load('questions');

        return view('entries.create', compact('collection'));
    }

    public function store(Request $request, Collection $collection, WalletService $wallet)
    {
        abort_unless($collection->status === 'published', 404);
        $collection->load('questions');

        $request->validate([
            'answers' => ['required', 'array'],
        ]);

        $answers = $request->input('answers', []);
        $raw = [];

        foreach ($collection->questions as $question) {
            $value = $answers[$question->id] ?? null;

            if (is_array($value)) {
                $value = implode(', ', $value);
            }

            if (filled($value)) {
                $raw[$question->title] = trim((string) $value);
            }
        }

        if (empty($raw)) {
            return back()->with('error', 'Please answer at least one question before submitting.')->withInput();
        }

        $entry = Entry::create([
            'collection_id' => $collection->id,
            'user_id' => Auth::id(),
            'raw_data' => $raw,
            'status' => 'raw',
        ]);

        $reward = (int) config('datacore.entry_reward');

        if ($reward > 0 && Auth::check()) {
            $wallet->credit(Auth::user(), $reward, 'reward', [
                'collection_id' => $collection->id,
                'description' => 'Entry reward — '.$collection->title,
                'activity' => 'You earned Rp '.number_format($reward, 0, ',', '.').' for contributing',
            ]);
        }

        Activity::log($collection->user_id, 'entry', 'New entry received', $collection->title.' got a new submission.');

        return redirect()->route('marketplace.show', $collection)
            ->with('success', 'Thanks for contributing! Rp '.number_format($reward, 0, ',', '.').' was added to your wallet.');
    }
}
