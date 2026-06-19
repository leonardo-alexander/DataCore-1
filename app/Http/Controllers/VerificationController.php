<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    public function index()
    {
        $verification = Auth::user()->verification()->firstOrCreate(['status' => 'unverified']);

        return view('verification.index', compact('verification'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_number' => ['required', 'string', 'max:50'],
            'id_card' => ['required', 'image', 'max:4096'],
            'selfie' => ['required', 'image', 'max:4096'],
        ]);

        $verification = Auth::user()->verification()->firstOrCreate([]);

        $verification->update([
            'id_number' => $data['id_number'],
            'id_card_url' => '/storage/'.$request->file('id_card')->store('verifications', 'public'),
            'selfie_url' => '/storage/'.$request->file('selfie')->store('verifications', 'public'),
            'status' => 'pending',
            'note' => null,
        ]);

        Activity::log(Auth::id(), 'system', 'Verification submitted', 'Your documents are under review.');

        return back()->with('success', 'Documents submitted. Verification usually completes within 24 hours.');
    }
}
