@extends('layouts.app')

@section('title', 'Contribute')

@section('content')
    @php $reward = (int) config('datacore.entry_reward'); @endphp

    <a href="{{ route('marketplace.show', $collection) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-900">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to dataset
    </a>

    <div class="mx-auto mt-5 max-w-2xl">
        <div class="relative overflow-hidden rounded-2xl bg-[#0b0f1c] p-6 text-white shadow-card">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-violet-600/20 blur-3xl"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-violet-300">Contribute an entry</p>
                    <h1 class="mt-1 font-display text-2xl font-semibold">{{ $collection->title }}</h1>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-xl bg-white/10 px-3 py-2 text-sm font-semibold text-emerald-300">
                    <i data-lucide="gift" class="h-4 w-4"></i> Earn Rp {{ number_format($reward, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('entries.store', $collection) }}" class="mt-6 space-y-5">
            @csrf

            @foreach ($collection->questions as $index => $question)
                <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-card">
                    <label class="flex items-start gap-2 text-sm font-medium text-slate-900">
                        <span class="font-mono text-xs text-slate-400">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>{{ $question->title }}</span>
                    </label>

                    <div class="mt-3">
                        @if ($question->type === 'choice' && is_array($question->options))
                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @foreach ($question->options as $option)
                                    <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 transition has-[:checked]:border-indigo-400 has-[:checked]:bg-indigo-50/60 has-[:checked]:text-indigo-700">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}" class="h-4 w-4 border-slate-300 text-indigo-600 focus:ring-indigo-200">
                                        {{ $option }}
                                    </label>
                                @endforeach
                            </div>
                        @elseif ($question->type === 'paragraph')
                            <textarea name="answers[{{ $question->id }}]" rows="3" placeholder="Your answer" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm placeholder:text-slate-400 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100"></textarea>
                        @elseif ($question->type === 'number')
                            <input type="number" name="answers[{{ $question->id }}]" placeholder="0" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm placeholder:text-slate-400 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                        @else
                            <input type="text" name="answers[{{ $question->id }}]" placeholder="Your answer" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm placeholder:text-slate-400 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 text-xs text-slate-500">
                <i data-lucide="shield" class="h-4 w-4"></i> Your responses are stored as raw data and anonymized during Clean 1.
            </div>

            <button type="submit" class="dc-spectrum inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                <i data-lucide="send" class="h-4 w-4"></i> Submit entry
            </button>
        </form>
    </div>
@endsection
