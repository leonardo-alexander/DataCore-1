@extends('layouts.app')

@section('title', 'Overview')

@section('content')
    @php
        $stateBadge = [
            'raw' => ['label' => 'Raw', 'class' => 'bg-slate-100 text-slate-600'],
            'clean1' => ['label' => 'Clean 1', 'class' => 'bg-indigo-50 text-indigo-700'],
            'clean2' => ['label' => 'Clean 2', 'class' => 'bg-violet-50 text-violet-700'],
        ];
        $activityIcon = [
            'system' => 'bell',
            'cleaning' => 'sparkles',
            'entry' => 'file-plus-2',
            'collection' => 'layers',
            'review' => 'star',
            'payment' => 'credit-card',
            'topup' => 'wallet',
            'reward' => 'gift',
            'purchase' => 'shopping-bag',
        ];
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-slate-900">Welcome back,
                {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }}</h1>
            <p class="mt-1 text-sm text-slate-500">Here's what's happening across your data refinery.</p>
        </div>
        <a href="{{ route('collections.create') }}"
            class="dc-spectrum inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
            <i data-lucide="plus" class="h-4 w-4"></i> New collection
        </a>
    </div>

    <div class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @php
            $cards = [
                [
                    'label' => 'Wallet balance',
                    'value' => 'Rp ' . number_format($stats['balance'], 0, ',', '.'),
                    'icon' => 'wallet',
                    'tile' => 'from-indigo-500 to-violet-500',
                ],
                [
                    'label' => 'Entries collected',
                    'value' => number_format($stats['entries']),
                    'icon' => 'database',
                    'tile' => 'from-violet-500 to-fuchsia-500',
                ],
                [
                    'label' => 'Published datasets',
                    'value' => number_format($stats['published']),
                    'icon' => 'layers',
                    'tile' => 'from-sky-500 to-indigo-500',
                ],
                [
                    'label' => 'Avg quality score',
                    'value' => $stats['quality'] ? number_format($stats['quality'], 2) : '—',
                    'icon' => 'gauge',
                    'tile' => 'from-fuchsia-500 to-pink-500',
                ],
            ];
        @endphp
        @foreach ($cards as $card)
            <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-card">
                <div class="flex items-center justify-between">
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br {{ $card['tile'] }} text-white shadow-glow">
                        <i data-lucide="{{ $card['icon'] }}" class="h-5 w-5"></i>
                    </span>
                </div>
                <p class="mt-4 font-display text-2xl font-semibold tracking-tight text-slate-900">{{ $card['value'] }}</p>
                <p class="mt-0.5 text-sm text-slate-500">{{ $card['label'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6">
        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card lg:col-span-2">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-lg font-semibold text-slate-900">Entries collected</h2>
                    <p class="text-sm text-slate-500">Last 12 months</p>
                </div>
                <span
                    class="rounded-full bg-slate-100 px-3 py-1 font-mono text-xs text-slate-500">{{ array_sum($chart['values']) }}
                    total</span>
            </div>
            <div class="mt-6 flex h-48 items-end gap-2">
                @foreach ($chart['values'] as $i => $value)
                    <div class="group flex flex-1 flex-col items-center gap-2">
                        <div class="relative flex w-full flex-1 items-end">
                            <div class="dc-spectrum w-full rounded-t-md opacity-90 transition group-hover:opacity-100"
                                style="height: {{ max(3, round(($value / $chart['max']) * 100)) }}%"
                                title="{{ $value }} entries"></div>
                        </div>
                        <span class="font-mono text-[10px] text-slate-400">{{ $chart['labels'][$i] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-lg font-semibold text-slate-900">Recent activity</h2>
                <a href="{{ route('transactions.index') }}"
                    class="text-sm font-medium text-indigo-600 hover:text-indigo-700">View transactions</a>
            </div>
            <div class="mt-4 divide-y divide-slate-50">
                @forelse ($activities as $activity)
                    <div class="flex items-start gap-3 py-3.5">
                        <span
                            class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500">
                            <i data-lucide="{{ $activityIcon[$activity->type] ?? 'circle-dot' }}" class="h-4 w-4"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-slate-900">{{ $activity->title }}</p>
                            @if ($activity->description)
                                <p class="text-sm text-slate-500">{{ $activity->description }}</p>
                            @endif
                        </div>
                        <span class="shrink-0 text-xs text-slate-400">{{ $activity->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-400">Nothing here yet.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
            <h2 class="font-display text-lg font-semibold text-slate-900">Quick actions</h2>
            <div class="mt-4 space-y-2.5">
                @php
                    $actions = [
                        ['route' => 'marketplace.index', 'icon' => 'compass', 'label' => 'Browse marketplace'],
                        ['route' => 'collections.create', 'icon' => 'plus', 'label' => 'Create a collection'],
                        ['route' => 'verification.index', 'icon' => 'shield-check', 'label' => 'Verify your identity'],
                        ['route' => 'wallet.index', 'icon' => 'wallet', 'label' => 'Top up wallet'],
                    ];
                @endphp
                @foreach ($actions as $action)
                    <a href="{{ route($action['route']) }}"
                        class="flex items-center gap-3 rounded-xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50/40 hover:text-indigo-700">
                        <i data-lucide="{{ $action['icon'] }}" class="h-4 w-4 text-indigo-500"></i>
                        {{ $action['label'] }}
                        <i data-lucide="arrow-right" class="ml-auto h-4 w-4 text-slate-300"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
