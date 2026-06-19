@extends('layouts.app')

@section('title', 'Wallet')

@section('content')
    @php
        $presets = [50000, 100000, 250000, 500000];
        $channels = [
            ['value' => 'Virtual Account', 'icon' => 'landmark', 'desc' => 'BCA, BNI, Mandiri'],
            ['value' => 'QRIS', 'icon' => 'qr-code', 'desc' => 'Scan to pay'],
            ['value' => 'E-wallet', 'icon' => 'smartphone', 'desc' => 'GoPay, OVO, Dana'],
        ];
        $methodIcon = ['bank' => 'landmark', 'ewallet' => 'smartphone', 'card' => 'credit-card'];
    @endphp

    <div>
        <h1 class="font-display text-3xl font-semibold tracking-tight text-slate-900">Wallet</h1>
        <p class="mt-1 text-sm text-slate-500">Top up to buy datasets and unlock Clean 2 refinement. Earnings from sales and contributions land here.</p>
    </div>

    <div class="mt-7 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-1">
            <div class="relative overflow-hidden rounded-2xl bg-[#0b0f1c] p-6 text-white shadow-card">
                <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full bg-violet-600/30 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-12 left-8 h-40 w-40 rounded-full bg-indigo-600/20 blur-3xl"></div>
                <div class="relative">
                    <div class="flex items-center justify-between">
                        <p class="font-mono text-[11px] uppercase tracking-[0.18em] text-slate-400">Available balance</p>
                        <i data-lucide="wallet" class="h-5 w-5 text-violet-300"></i>
                    </div>
                    <p class="mt-3 font-display text-4xl font-semibold tracking-tight">@rupiah($balance)</p>
                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                            <p class="flex items-center gap-1.5 text-[11px] text-emerald-300"><i data-lucide="arrow-down-left" class="h-3.5 w-3.5"></i> Earned</p>
                            <p class="mt-1 font-mono text-sm font-semibold">@rupiah($earned)</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                            <p class="flex items-center gap-1.5 text-[11px] text-rose-300"><i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i> Spent</p>
                            <p class="mt-1 font-mono text-sm font-semibold">@rupiah($spent)</p>
                        </div>
                    </div>
                    <a href="{{ route('transactions.index') }}" class="mt-5 inline-flex items-center gap-1.5 text-sm font-medium text-violet-300 hover:text-violet-200">
                        View all transactions <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </div>

            <div class="mt-6 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-card">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-base font-semibold text-slate-900">Payment methods</h2>
                    <span class="font-mono text-[11px] text-slate-400">{{ $methods->count() }} saved</span>
                </div>
                <div class="mt-4 space-y-2.5">
                    @forelse ($methods as $method)
                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/50 p-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-slate-500 shadow-sm">
                                <i data-lucide="{{ $methodIcon[$method->type] ?? 'credit-card' }}" class="h-4 w-4"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-900">{{ $method->name }}</p>
                                <p class="truncate font-mono text-xs text-slate-400">{{ $method->details['account'] ?? '' }}</p>
                            </div>
                            <form method="POST" action="{{ route('payment-methods.destroy', $method) }}" class="ml-auto">
                                @csrf
                                @method('DELETE')
                                <button class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-300 transition hover:bg-rose-50 hover:text-rose-500">
                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="rounded-xl border border-dashed border-slate-200 px-3 py-4 text-center text-xs text-slate-400">No payment methods saved yet.</p>
                    @endforelse
                </div>

                <div x-data="{ open: false }" class="mt-3">
                    <button @click="open = !open" class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 py-2.5 text-sm font-medium text-slate-600 transition hover:border-indigo-200 hover:text-indigo-600">
                        <i data-lucide="plus" class="h-4 w-4"></i> Add method
                    </button>
                    <form method="POST" action="{{ route('payment-methods.store') }}" x-show="open" x-cloak x-transition class="mt-3 space-y-3 rounded-xl border border-slate-200 bg-slate-50/40 p-4">
                        @csrf
                        <select name="type" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                            <option value="bank">Bank account</option>
                            <option value="ewallet">E-wallet</option>
                            <option value="card">Card</option>
                        </select>
                        <input type="text" name="name" placeholder="Label (e.g. BCA Main)" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                        <input type="text" name="account" placeholder="Account / number" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 font-mono text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                        <button class="dc-spectrum w-full rounded-lg py-2 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">Save method</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('wallet.topup') }}"
                  x-data="{ amount: 100000, method: 'Virtual Account', format(v) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(v || 0); } }"
                  class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                @csrf
                <h2 class="font-display text-lg font-semibold text-slate-900">Top up balance</h2>
                <p class="mt-1 text-sm text-slate-500">Choose an amount and a payment channel.</p>

                <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($presets as $preset)
                        <button type="button" @click="amount = {{ $preset }}"
                                :class="amount === {{ $preset }} ? 'border-indigo-400 bg-indigo-50/70 text-indigo-700 ring-4 ring-indigo-100' : 'border-slate-200 text-slate-600 hover:border-indigo-200'"
                                class="rounded-xl border py-3 text-sm font-semibold transition">
                            @rupiah($preset)
                        </button>
                    @endforeach
                </div>

                <div class="mt-4">
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Custom amount</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-medium text-slate-400">Rp</span>
                        <input type="number" name="amount" x-model.number="amount" min="10000" step="1000"
                               class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 font-mono text-sm text-slate-900 focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                    </div>
                    <p class="mt-1.5 text-xs text-slate-400">Minimum @rupiah(config('datacore.min_topup')).</p>
                </div>

                <div class="mt-5">
                    <label class="mb-2 block text-sm font-medium text-slate-700">Payment channel</label>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        @foreach ($channels as $channel)
                            <label :class="method === '{{ $channel['value'] }}' ? 'border-indigo-400 bg-indigo-50/60 ring-4 ring-indigo-100' : 'border-slate-200 hover:border-indigo-200'"
                                   class="flex cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition">
                                <input type="radio" name="method" value="{{ $channel['value'] }}" x-model="method" class="sr-only">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-indigo-600 shadow-sm">
                                    <i data-lucide="{{ $channel['icon'] }}" class="h-4 w-4"></i>
                                </span>
                                <span>
                                    <span class="block text-sm font-semibold text-slate-900">{{ $channel['value'] }}</span>
                                    <span class="block text-xs text-slate-400">{{ $channel['desc'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 flex flex-col-reverse items-stretch gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs text-slate-400">You will be charged</p>
                        <p class="font-display text-2xl font-semibold text-slate-900" x-text="format(amount)"></p>
                    </div>
                    <button type="submit" class="dc-spectrum inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                        <i data-lucide="plus-circle" class="h-4 w-4"></i> Top up now
                    </button>
                </div>
            </form>

            <div class="mt-6 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-base font-semibold text-slate-900">Recent activity</h2>
                    <a href="{{ route('transactions.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">View all</a>
                </div>
                <div class="mt-4 divide-y divide-slate-50">
                    @forelse ($transactions as $tx)
                        <div class="flex items-center gap-3 py-3">
                            <span @class([
                                'flex h-9 w-9 items-center justify-center rounded-xl',
                                'bg-emerald-50 text-emerald-600' => $tx->direction === 'credit',
                                'bg-rose-50 text-rose-600' => $tx->direction === 'debit',
                            ])>
                                <i data-lucide="{{ $tx->direction === 'credit' ? 'arrow-down-left' : 'arrow-up-right' }}" class="h-4 w-4"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-900">{{ $tx->description ?? ucfirst($tx->type) }}</p>
                                <p class="font-mono text-xs text-slate-400">{{ $tx->reference }} · {{ $tx->created_at->format('d M, H:i') }}</p>
                            </div>
                            <p @class(['font-mono text-sm font-semibold', 'text-emerald-600' => $tx->direction === 'credit', 'text-slate-700' => $tx->direction === 'debit'])>
                                {{ $tx->direction === 'credit' ? '+' : '−' }}@rupiah($tx->amount)
                            </p>
                        </div>
                    @empty
                        <p class="py-8 text-center text-sm text-slate-400">No transactions yet. Top up to get started.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
