@extends('layouts.app')

@section('title', 'My Collections')

@section('content')
    @php
        $gradients = ['from-indigo-500 to-violet-500', 'from-sky-500 to-indigo-500', 'from-fuchsia-500 to-purple-500', 'from-violet-600 to-sky-500'];
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-slate-900">My Collections</h1>
            <p class="mt-1 text-sm text-slate-500">Create surveys, collect entries, and refine them into market-ready datasets.</p>
        </div>
        <a href="{{ route('collections.create') }}" class="dc-spectrum inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
            <i data-lucide="plus" class="h-4 w-4"></i> New collection
        </a>
    </div>

    <div class="mt-7 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-card">
        @if ($collections->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/60 text-xs font-medium uppercase tracking-wide text-slate-400">
                            <th class="px-6 py-3.5">Collection</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5">Entries</th>
                            <th class="px-6 py-3.5">Price</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach ($collections as $collection)
                            @php $state = $collection->cleanState(); @endphp
                            <tr class="transition hover:bg-slate-50/50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br {{ $gradients[$collection->id % count($gradients)] }} text-white shadow-glow">
                                            <i data-lucide="layers" class="h-5 w-5"></i>
                                        </span>
                                        <div>
                                            <a href="{{ route('marketplace.show', $collection) }}" class="font-medium text-slate-900 hover:text-indigo-600">{{ $collection->title }}</a>
                                            <div class="mt-0.5 flex items-center gap-2 text-xs text-slate-400">
                                                <span>{{ $collection->category->name ?? 'Uncategorized' }}</span>
                                                <span>·</span>
                                                <span @class(['font-medium', 'text-violet-600' => $state === 'clean2', 'text-indigo-600' => $state === 'clean1', 'text-slate-400' => $state === 'raw'])>{{ $state === 'clean2' ? 'Clean 2' : ($state === 'clean1' ? 'Clean 1' : 'Raw') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span @class(['inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium', 'bg-emerald-50 text-emerald-700' => $collection->status === 'published', 'bg-amber-50 text-amber-700' => $collection->status === 'draft'])>
                                        <span @class(['h-1.5 w-1.5 rounded-full', 'bg-emerald-500' => $collection->status === 'published', 'bg-amber-500' => $collection->status === 'draft'])></span>
                                        {{ ucfirst($collection->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-mono text-sm text-slate-600">{{ number_format($collection->entries_count) }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $collection->price > 0 ? 'Rp '.number_format($collection->price, 0, ',', '.') : 'Free' }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end" x-data="{ open: false }">
                                        <div class="relative">
                                            <button @click="open = !open" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                                                <i data-lucide="more-horizontal" class="h-4 w-4"></i>
                                            </button>
                                            <div x-show="open" x-cloak @click.outside="open = false" x-transition class="absolute right-0 z-10 mt-1 w-44 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-xl">
                                                <a href="{{ route('marketplace.show', $collection) }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50"><i data-lucide="eye" class="h-4 w-4 text-slate-400"></i> View</a>
                                                <a href="{{ route('collections.edit', $collection) }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50"><i data-lucide="pencil" class="h-4 w-4 text-slate-400"></i> Edit</a>
                                                <a href="{{ route('collections.export', $collection) }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50"><i data-lucide="download" class="h-4 w-4 text-slate-400"></i> Export CSV</a>
                                                <form method="POST" action="{{ route('collections.destroy', $collection) }}" onsubmit="return confirm('Delete this collection? This cannot be undone.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="flex w-full items-center gap-2.5 px-4 py-2 text-sm text-rose-600 hover:bg-rose-50"><i data-lucide="trash-2" class="h-4 w-4"></i> Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="py-16 text-center">
                <i data-lucide="layers" class="mx-auto h-8 w-8 text-slate-300"></i>
                <p class="mt-3 font-medium text-slate-600">No collections yet</p>
                <p class="text-sm text-slate-400">Create your first collection to start gathering data.</p>
                <a href="{{ route('collections.create') }}" class="dc-spectrum mt-5 inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                    <i data-lucide="plus" class="h-4 w-4"></i> New collection
                </a>
            </div>
        @endif
    </div>
@endsection
