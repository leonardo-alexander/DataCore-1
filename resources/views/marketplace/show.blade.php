@extends('layouts.app')

@section('title', $collection->title)

@section('content')
    @php
        $state = $collection->cleanState();
        $report = $collection->cleaning_report['quality'] ?? null;
        $avgRating = $collection->averageRating();
        $fee = (int) config('datacore.clean2_fee');
    @endphp

    <a href="{{ route('marketplace.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-900">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to marketplace
    </a>

    <div class="mt-5 grid grid-cols-1 gap-8 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($collection->category)
                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-600">{{ $collection->category->name }}</span>
                    @endif
                    <span @class(['rounded-full px-3 py-1 text-xs font-semibold', 'bg-violet-50 text-violet-700' => $state === 'clean2', 'bg-indigo-50 text-indigo-700' => $state === 'clean1', 'bg-slate-100 text-slate-600' => $state === 'raw'])>
                        {{ $state === 'clean2' ? 'Clean 2 · Premium' : ($state === 'clean1' ? 'Clean 1 · Free tier' : 'Raw data') }}
                    </span>
                </div>
                <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-slate-900">{{ $collection->title }}</h1>
                <p class="mt-2 max-w-2xl text-slate-600">{{ $collection->description ?: 'A refined dataset from the DataCore community.' }}</p>

                <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="dc-spectrum flex h-7 w-7 items-center justify-center rounded-full text-[11px] font-semibold text-white">{{ strtoupper(mb_substr($collection->user->name, 0, 2)) }}</span>
                        <span class="font-medium text-slate-700">{{ $collection->user->name }}</span>
                        @if ($collection->user->isVerified())
                            <span class="inline-flex items-center gap-1 text-emerald-600"><i data-lucide="badge-check" class="h-4 w-4"></i></span>
                        @endif
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-amber-500">
                        <i data-lucide="star" class="h-4 w-4 fill-current"></i>
                        <span class="font-semibold text-slate-700">{{ $avgRating ?: '—' }}</span>
                        <span class="text-slate-400">({{ $collection->reviews_count }})</span>
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                @php
                    $metrics = [
                        ['label' => 'Rows', 'value' => number_format($collection->entries_count), 'icon' => 'database'],
                        ['label' => 'Quality', 'value' => $collection->quality_score !== null ? number_format($collection->quality_score, 2) : '—', 'icon' => 'gauge'],
                        ['label' => 'Fields', 'value' => $collection->questions->count(), 'icon' => 'columns-3'],
                    ];
                @endphp
                @foreach ($metrics as $m)
                    <div class="rounded-2xl border border-slate-200/70 bg-white p-4 shadow-card">
                        <i data-lucide="{{ $m['icon'] }}" class="h-4 w-4 text-indigo-500"></i>
                        <p class="mt-2 font-display text-xl font-semibold text-slate-900">{{ $m['value'] }}</p>
                        <p class="text-xs text-slate-500">{{ $m['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-card"
                 x-data="{ tab: '{{ $state === 'raw' ? 'raw' : ($state === 'clean1' ? 'clean1' : 'clean2') }}' }">
                <div class="flex items-center gap-1 border-b border-slate-100 px-4 pt-3">
                    @php
                        $tabs = [
                            ['key' => 'raw', 'label' => 'Raw', 'badge' => null],
                            ['key' => 'clean1', 'label' => 'Clean 1', 'badge' => 'Free'],
                            ['key' => 'clean2', 'label' => 'Clean 2', 'badge' => 'Pro'],
                        ];
                    @endphp
                    @foreach ($tabs as $t)
                        <button @click="tab = '{{ $t['key'] }}'"
                                :class="tab === '{{ $t['key'] }}' ? 'border-indigo-500 text-slate-900' : 'border-transparent text-slate-400 hover:text-slate-600'"
                                class="flex items-center gap-2 border-b-2 px-3 pb-3 text-sm font-medium transition">
                            {{ $t['label'] }}
                            @if ($t['badge'])
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $t['badge'] === 'Pro' ? 'bg-violet-100 text-violet-700' : 'bg-emerald-100 text-emerald-700' }}">{{ $t['badge'] }}</span>
                            @endif
                        </button>
                    @endforeach
                    <div class="ml-auto pb-2">
                        <span class="hidden items-center gap-1.5 font-mono text-[10px] uppercase tracking-wide text-slate-400 sm:inline-flex">
                            <i data-lucide="arrow-right" class="h-3 w-3"></i> Refinement preview
                        </span>
                    </div>
                </div>

                <div class="bg-[#0b0f1c] p-5">
                    <div x-show="tab === 'raw'">
                        @forelse ($preview['raw'] as $row)
                            <pre class="mb-2 overflow-x-auto rounded-lg bg-white/5 p-3 font-mono text-xs leading-relaxed text-slate-300">{{ json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                        @empty
                            <p class="py-6 text-center text-sm text-slate-500">No entries collected yet.</p>
                        @endforelse
                    </div>
                    <div x-show="tab === 'clean1'" x-cloak>
                        @forelse ($preview['clean1'] as $row)
                            <pre class="mb-2 overflow-x-auto rounded-lg bg-white/5 p-3 font-mono text-xs leading-relaxed text-emerald-200">{{ json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                        @empty
                            <div class="py-8 text-center">
                                <i data-lucide="sparkles" class="mx-auto h-6 w-6 text-slate-600"></i>
                                <p class="mt-2 text-sm text-slate-400">Clean 1 has not been run yet.</p>
                            </div>
                        @endforelse
                    </div>
                    <div x-show="tab === 'clean2'" x-cloak>
                        @if (! $preview['clean2']->count())
                            <div class="py-8 text-center">
                                <i data-lucide="lock" class="mx-auto h-6 w-6 text-slate-600"></i>
                                <p class="mt-2 text-sm text-slate-400">Clean 2 has not been run yet.</p>
                            </div>
                        @elseif ($owns || $purchased)
                            @foreach ($preview['clean2'] as $row)
                                <pre class="mb-2 overflow-x-auto rounded-lg bg-white/5 p-3 font-mono text-xs leading-relaxed text-violet-200">{{ json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                            @endforeach
                        @else
                            <div class="relative">
                                <pre class="overflow-hidden rounded-lg bg-white/5 p-3 font-mono text-xs leading-relaxed text-violet-200/40 blur-sm">{{ json_encode($preview['clean2']->first(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <i data-lucide="lock" class="h-6 w-6 text-violet-300"></i>
                                    <p class="mt-2 text-sm font-medium text-white">Clean 2 data is premium</p>
                                    <p class="text-xs text-slate-400">Purchase this dataset to unlock fully refined rows.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-lg font-semibold text-slate-900">Reviews</h2>
                    <span class="inline-flex items-center gap-1.5 text-sm text-amber-500"><i data-lucide="star" class="h-4 w-4 fill-current"></i> <span class="font-semibold text-slate-700">{{ $avgRating ?: '—' }}</span></span>
                </div>

                @if ($canReview)
                    <form method="POST" action="{{ route('reviews.store', $collection) }}" class="mt-4 rounded-xl border border-slate-200 bg-slate-50/60 p-4" x-data="{ rating: 5 }">
                        @csrf
                        <p class="text-sm font-medium text-slate-700">Leave a review</p>
                        <div class="mt-2 flex items-center gap-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" @click="rating = {{ $i }}" class="transition">
                                    <i data-lucide="star" class="h-6 w-6" :class="rating >= {{ $i }} ? 'fill-amber-400 text-amber-400' : 'text-slate-300'"></i>
                                </button>
                            @endfor
                            <input type="hidden" name="rating" :value="rating">
                        </div>
                        <textarea name="comment" rows="2" placeholder="Share your thoughts about this dataset..." class="mt-3 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm placeholder:text-slate-400 focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100"></textarea>
                        <button class="dc-spectrum mt-3 inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                            <i data-lucide="send" class="h-4 w-4"></i> Submit review
                        </button>
                    </form>
                @endif

                <div class="mt-4 divide-y divide-slate-50">
                    @forelse ($collection->reviews as $review)
                        <div class="py-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-600">{{ strtoupper(mb_substr($review->user->name, 0, 2)) }}</span>
                                    <span class="text-sm font-medium text-slate-800">{{ $review->user->name }}</span>
                                </div>
                                <div class="flex items-center gap-0.5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i data-lucide="star" class="h-3.5 w-3.5 {{ $i <= $review->rating ? 'fill-amber-400 text-amber-400' : 'text-slate-200' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            @if ($review->comment)
                                <p class="mt-2 text-sm text-slate-600">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="py-6 text-sm text-slate-400">No reviews yet. Be the first to review this dataset.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="space-y-5 lg:sticky lg:top-24">
                <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                    <p class="text-sm text-slate-500">Price</p>
                    <p class="mt-1 font-display text-3xl font-semibold text-slate-900">{{ $collection->price > 0 ? 'Rp '.number_format($collection->price, 0, ',', '.') : 'Free' }}</p>

                    @if ($owns)
                        <div class="mt-4 rounded-xl border border-indigo-100 bg-indigo-50/60 px-4 py-3 text-sm font-medium text-indigo-700">
                            <i data-lucide="crown" class="mr-1 inline h-4 w-4"></i> This is your dataset
                        </div>
                        <a href="{{ route('collections.edit', $collection) }}" class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            <i data-lucide="pencil" class="h-4 w-4"></i> Edit collection
                        </a>
                        <a href="{{ route('collections.export', $collection) }}" class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-indigo-600 transition hover:bg-indigo-50">
                            <i data-lucide="download" class="h-4 w-4"></i> Export CSV
                        </a>
                    @elseif ($purchased)
                        <div class="mt-4 rounded-xl border border-emerald-100 bg-emerald-50/60 px-4 py-3 text-sm font-medium text-emerald-700">
                            <i data-lucide="check-circle-2" class="mr-1 inline h-4 w-4"></i> You own this dataset
                        </div>
                        <a href="{{ route('collections.export', $collection) }}" class="dc-spectrum mt-3 inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                            <i data-lucide="download" class="h-4 w-4"></i> Download CSV
                        </a>
                    @else
                        <form method="POST" action="{{ route('purchases.store', $collection) }}" class="mt-4">
                            @csrf
                            <button class="dc-spectrum inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                                <i data-lucide="{{ $collection->price > 0 ? 'shopping-cart' : 'download' }}" class="h-4 w-4"></i>
                                {{ $collection->price > 0 ? 'Buy now' : 'Get for free' }}
                            </button>
                        </form>
                        <ul class="mt-4 space-y-2 text-sm text-slate-500">
                            @foreach (['Full dataset access', 'Clean 2 refined rows', 'One-click CSV export'] as $feat)
                                <li class="flex items-center gap-2"><i data-lucide="check" class="h-4 w-4 text-emerald-500"></i> {{ $feat }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                @if ($owns)
                    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                        <h3 class="font-display text-base font-semibold text-slate-900">Refine this dataset</h3>
                        <p class="mt-1 text-sm text-slate-500">Run the cleaning pipeline over your collected entries.</p>

                        <form method="POST" action="{{ route('collections.clean1', $collection) }}" class="mt-4">
                            @csrf
                            <button class="flex w-full items-center justify-between rounded-xl border border-indigo-200 bg-indigo-50/60 px-4 py-3 text-left transition hover:bg-indigo-50">
                                <span>
                                    <span class="block text-sm font-semibold text-indigo-700">Run Clean 1</span>
                                    <span class="block text-xs text-indigo-600/80">PII stripping + quality scoring</span>
                                </span>
                                <span class="rounded-lg bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Free</span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('collections.clean2', $collection) }}" class="mt-3">
                            @csrf
                            <button class="flex w-full items-center justify-between rounded-xl border border-violet-200 bg-violet-50/60 px-4 py-3 text-left transition hover:bg-violet-50">
                                <span>
                                    <span class="block text-sm font-semibold text-violet-700">Run Clean 2</span>
                                    <span class="block text-xs text-violet-600/80">Dedupe, validate, type-cast, normalize</span>
                                </span>
                                <span class="rounded-lg bg-violet-100 px-2.5 py-1 text-xs font-semibold text-violet-700">Rp {{ number_format($fee, 0, ',', '.') }}</span>
                            </button>
                        </form>

                        @if ($report)
                            <div class="mt-4 rounded-xl bg-slate-50 p-4">
                                <p class="font-mono text-[10px] uppercase tracking-wide text-slate-400">Last cleaning report</p>
                                <div class="mt-2 grid grid-cols-3 gap-2 text-center">
                                    <div><p class="font-display text-lg font-semibold text-slate-900">{{ $report['final_quality_score'] ?? '—' }}</p><p class="text-[11px] text-slate-400">Score</p></div>
                                    <div><p class="font-display text-lg font-semibold text-slate-900">{{ $report['avg_score'] ?? '—' }}</p><p class="text-[11px] text-slate-400">Avg</p></div>
                                    <div><p class="font-display text-lg font-semibold text-slate-900">{{ $report['row_count'] ?? '—' }}</p><p class="text-[11px] text-slate-400">Rows</p></div>
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                        <div class="flex items-center gap-2 text-slate-900">
                            <i data-lucide="hand-coins" class="h-5 w-5 text-indigo-500"></i>
                            <h3 class="font-display text-base font-semibold">Want to contribute?</h3>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">Answer this collection's questions and earn a reward for every entry.</p>
                        <a href="{{ route('entries.create', $collection) }}" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-600">
                            <i data-lucide="plus" class="h-4 w-4"></i> Contribute an entry
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
