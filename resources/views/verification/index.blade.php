@extends('layouts.app')

@section('title', 'Verification')

@section('content')
    @php
        $status = $verification->status ?? 'unverified';
        $states = [
            'unverified' => ['label' => 'Not verified', 'icon' => 'shield', 'wrap' => 'border-slate-200 bg-slate-50', 'tile' => 'bg-slate-400', 'text' => 'text-slate-900', 'sub' => 'text-slate-500', 'msg' => 'Verify your identity to unlock selling, payouts, and a trust badge on your datasets.'],
            'pending'  => ['label' => 'Under review', 'icon' => 'clock', 'wrap' => 'border-amber-200 bg-amber-50', 'tile' => 'bg-amber-500', 'text' => 'text-amber-900', 'sub' => 'text-amber-700', 'msg' => 'We received your documents. Review usually takes less than 24 hours.'],
            'verified' => ['label' => 'Verified', 'icon' => 'badge-check', 'wrap' => 'border-emerald-200 bg-emerald-50', 'tile' => 'bg-emerald-500', 'text' => 'text-emerald-900', 'sub' => 'text-emerald-700', 'msg' => 'Your identity is confirmed. You can sell datasets and withdraw earnings.'],
            'rejected' => ['label' => 'Action needed', 'icon' => 'alert-triangle', 'wrap' => 'border-rose-200 bg-rose-50', 'tile' => 'bg-rose-500', 'text' => 'text-rose-900', 'sub' => 'text-rose-700', 'msg' => $verification->note ?: 'We could not read your documents clearly. Please re-upload using the tips below.'],
        ];
        $s = $states[$status] ?? $states['unverified'];
        $showForm = in_array($status, ['unverified', 'rejected'], true);
    @endphp

    <div>
        <h1 class="font-display text-3xl font-semibold tracking-tight text-slate-900">Verification</h1>
        <p class="mt-1 text-sm text-slate-500">Confirm your identity to build trust and start selling on DataCore.</p>
    </div>

    <div class="mt-7 flex items-start gap-4 rounded-2xl border {{ $s['wrap'] }} p-5">
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $s['tile'] }} text-white shadow-sm">
            <i data-lucide="{{ $s['icon'] }}" class="h-5 w-5"></i>
        </span>
        <div class="min-w-0">
            <div class="flex items-center gap-2">
                <p class="font-display text-base font-semibold {{ $s['text'] }}">{{ $s['label'] }}</p>
                <span class="rounded-full bg-white/70 px-2 py-0.5 font-mono text-[10px] uppercase tracking-wide {{ $s['sub'] }}">status</span>
            </div>
            <p class="mt-0.5 text-sm {{ $s['sub'] }}">{{ $s['msg'] }}</p>
        </div>
    </div>

    @if (! $showForm)
        <div class="mt-6 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $status === 'verified' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                    <i data-lucide="{{ $status === 'verified' ? 'check-circle-2' : 'loader' }}" class="h-5 w-5"></i>
                </span>
                <div>
                    <p class="text-sm font-semibold text-slate-900">{{ $status === 'verified' ? 'Identity confirmed' : 'Documents submitted' }}</p>
                    <p class="text-sm text-slate-500">ID on file: <span class="font-mono">{{ $verification->id_number ? '•••• '.substr($verification->id_number, -4) : 'n/a' }}</span></p>
                </div>
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('verification.store') }}" enctype="multipart/form-data" class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
            @csrf

            <div class="space-y-6 lg:col-span-2">
                <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">ID number</label>
                    <input type="text" name="id_number" value="{{ old('id_number', $verification->id_number) }}" placeholder="National ID / passport number"
                           class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 font-mono text-sm text-slate-900 placeholder:font-sans placeholder:text-slate-400 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                    @error('id_number')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div x-data="{ name: '', drag: false }" class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-card">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600"><i data-lucide="id-card" class="h-4.5 w-4.5"></i></span>
                            <div><p class="text-sm font-semibold text-slate-900">ID card</p><p class="text-xs text-slate-400">KTP, passport, or license</p></div>
                        </div>
                        <label @dragover.prevent="drag = true" @dragleave.prevent="drag = false" @drop="drag = false"
                               :class="drag ? 'border-indigo-400 bg-indigo-50/50' : 'border-slate-200 hover:border-indigo-300 hover:bg-slate-50'"
                               class="mt-4 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed px-4 py-8 text-center transition">
                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-500"><i data-lucide="upload-cloud" class="h-5 w-5"></i></span>
                            <p class="mt-3 text-sm font-medium text-slate-700" x-show="!name">Drop file or <span class="text-indigo-600">browse</span></p>
                            <p class="mt-3 flex items-center gap-1.5 text-sm font-medium text-emerald-600" x-show="name" x-cloak><i data-lucide="check-circle-2" class="h-4 w-4"></i><span x-text="name"></span></p>
                            <p class="mt-1 text-xs text-slate-400" x-show="!name">PNG or JPG, max 4MB</p>
                            <input type="file" name="id_card" accept="image/*" class="hidden" @change="name = $event.target.files[0]?.name ?? ''">
                        </label>
                        @error('id_card')<p class="mt-2 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>

                    <div x-data="{ name: '', drag: false }" class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-card">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-50 text-violet-600"><i data-lucide="scan-face" class="h-4.5 w-4.5"></i></span>
                            <div><p class="text-sm font-semibold text-slate-900">Selfie</p><p class="text-xs text-slate-400">Clear photo of your face</p></div>
                        </div>
                        <label @dragover.prevent="drag = true" @dragleave.prevent="drag = false" @drop="drag = false"
                               :class="drag ? 'border-violet-400 bg-violet-50/50' : 'border-slate-200 hover:border-violet-300 hover:bg-slate-50'"
                               class="mt-4 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed px-4 py-8 text-center transition">
                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-500"><i data-lucide="camera" class="h-5 w-5"></i></span>
                            <p class="mt-3 text-sm font-medium text-slate-700" x-show="!name">Drop file or <span class="text-violet-600">browse</span></p>
                            <p class="mt-3 flex items-center gap-1.5 text-sm font-medium text-emerald-600" x-show="name" x-cloak><i data-lucide="check-circle-2" class="h-4 w-4"></i><span x-text="name"></span></p>
                            <p class="mt-1 text-xs text-slate-400" x-show="!name">PNG or JPG, max 4MB</p>
                            <input type="file" name="selfie" accept="image/*" class="hidden" @change="name = $event.target.files[0]?.name ?? ''">
                        </label>
                        @error('selfie')<p class="mt-2 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="flex items-center gap-2 text-xs text-slate-400"><i data-lucide="lock" class="h-3.5 w-3.5"></i> Documents are encrypted and only used for verification.</p>
                    <button type="submit" class="dc-spectrum inline-flex items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                        <i data-lucide="shield-check" class="h-4 w-4"></i> Submit for review
                    </button>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                    <h2 class="font-display text-base font-semibold text-slate-900">Tips for approval</h2>
                    <ul class="mt-4 space-y-3.5">
                        @foreach ([['icon' => 'sun', 'text' => 'Use good lighting, avoid glare'], ['icon' => 'maximize', 'text' => 'Fit the whole document in frame'], ['icon' => 'eye', 'text' => 'Keep text sharp and readable'], ['icon' => 'user-check', 'text' => 'Selfie must match your ID photo']] as $tip)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500"><i data-lucide="{{ $tip['icon'] }}" class="h-3.5 w-3.5"></i></span>
                                <span class="text-sm text-slate-600">{{ $tip['text'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-5 rounded-xl border border-indigo-100 bg-indigo-50/60 p-4">
                        <p class="flex items-center gap-2 text-sm font-semibold text-indigo-900"><i data-lucide="sparkles" class="h-4 w-4"></i> Why verify?</p>
                        <p class="mt-1.5 text-xs leading-relaxed text-indigo-700/90">Verified sellers get a trust badge on every dataset, unlock payouts, and earn buyer confidence.</p>
                    </div>
                </div>
            </div>
        </form>
    @endif
@endsection
