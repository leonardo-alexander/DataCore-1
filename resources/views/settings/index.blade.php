@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <div>
        <h1 class="font-display text-3xl font-semibold tracking-tight text-slate-900">Settings</h1>
        <p class="mt-1 text-sm text-slate-500">Manage your account, notifications, and security preferences.</p>
    </div>

    <form method="POST" action="{{ route('settings.update') }}" class="mt-7 grid grid-cols-1 gap-6 lg:grid-cols-[220px_1fr]">
        @csrf
        @method('PUT')

        <aside class="lg:sticky lg:top-24 lg:self-start">
            <nav class="flex gap-2 overflow-x-auto lg:flex-col lg:gap-1">
                @php
                    $sections = [
                        ['href' => '#account', 'icon' => 'user-cog', 'label' => 'Account', 'active' => true],
                        ['href' => '#notifications', 'icon' => 'bell', 'label' => 'Notifications', 'active' => false],
                        ['href' => '#security', 'icon' => 'shield', 'label' => 'Security', 'active' => false],
                        ['href' => '#danger', 'icon' => 'triangle-alert', 'label' => 'Danger zone', 'active' => false],
                    ];
                @endphp
                @foreach ($sections as $sec)
                    <a href="{{ $sec['href'] }}" @class([
                        'flex items-center gap-2.5 whitespace-nowrap rounded-xl px-3.5 py-2.5 text-sm font-medium transition',
                        'bg-white text-indigo-600 shadow-card' => $sec['active'],
                        'text-slate-500 hover:bg-white hover:text-slate-900' => ! $sec['active'],
                    ])>
                        <i data-lucide="{{ $sec['icon'] }}" class="h-4 w-4"></i> {{ $sec['label'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="space-y-6">
            <section id="account" class="scroll-mt-24 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600"><i data-lucide="user-cog" class="h-4.5 w-4.5"></i></span>
                    <h2 class="font-display text-lg font-semibold text-slate-900">Account</h2>
                </div>
                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Email address</label>
                        <input type="email" name="email" value="rangga@example.com" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Username</label>
                        <input type="text" name="username" value="rangga.aditya" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Language</label>
                        <select name="language" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                            <option>English</option>
                            <option>Bahasa Indonesia</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Currency</label>
                        <select name="currency" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                            <option>IDR — Indonesian Rupiah</option>
                            <option>USD — US Dollar</option>
                        </select>
                    </div>
                </div>
            </section>

            <section id="notifications" class="scroll-mt-24 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-50 text-violet-600"><i data-lucide="bell" class="h-4.5 w-4.5"></i></span>
                    <h2 class="font-display text-lg font-semibold text-slate-900">Notifications</h2>
                </div>
                <div class="mt-3 divide-y divide-slate-100">
                    @php
                        $toggles = [
                            ['name' => 'notify_sales', 'title' => 'Dataset sales', 'desc' => 'When someone purchases one of your datasets', 'on' => true],
                            ['name' => 'notify_rewards', 'title' => 'Entry rewards', 'desc' => 'When you earn a reward for a submitted entry', 'on' => true],
                            ['name' => 'notify_cleaning', 'title' => 'Cleaning results', 'desc' => 'When refinement of your raw data finishes', 'on' => true],
                            ['name' => 'notify_marketing', 'title' => 'Product updates', 'desc' => 'Occasional news about new Prism features', 'on' => false],
                        ];
                    @endphp
                    @foreach ($toggles as $t)
                        <div class="flex items-center justify-between gap-4 py-4" x-data="{ on: {{ $t['on'] ? 'true' : 'false' }} }">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $t['title'] }}</p>
                                <p class="text-xs text-slate-400">{{ $t['desc'] }}</p>
                            </div>
                            <button type="button" @click="on = !on" :class="on ? 'prism-spectrum' : 'bg-slate-200'" class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition">
                                <span :class="on ? 'translate-x-5' : 'translate-x-1'" class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition"></span>
                            </button>
                            <input type="hidden" :name="'{{ $t['name'] }}'" :value="on ? 1 : 0">
                        </div>
                    @endforeach
                </div>
            </section>

            <section id="security" class="scroll-mt-24 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-600"><i data-lucide="shield" class="h-4.5 w-4.5"></i></span>
                    <h2 class="font-display text-lg font-semibold text-slate-900">Security</h2>
                </div>
                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div x-data="{ show: false }" class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">New password</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password" placeholder="••••••••••" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 pr-11 text-sm text-slate-900 placeholder:text-slate-400 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                            <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                <i data-lucide="eye" class="h-4 w-4" x-show="!show"></i>
                                <i data-lucide="eye-off" class="h-4 w-4" x-show="show" x-cloak></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Confirm password</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••••" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50/60 p-4" x-data="{ on: false }">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-slate-500 shadow-sm"><i data-lucide="smartphone" class="h-4 w-4"></i></span>
                        <div>
                            <p class="text-sm font-medium text-slate-900">Two-factor authentication</p>
                            <p class="text-xs text-slate-400">Require a one-time code at login</p>
                        </div>
                    </div>
                    <button type="button" @click="on = !on" :class="on ? 'prism-spectrum' : 'bg-slate-200'" class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition">
                        <span :class="on ? 'translate-x-5' : 'translate-x-1'" class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition"></span>
                    </button>
                    <input type="hidden" name="two_factor" :value="on ? 1 : 0">
                </div>
            </section>

            <section id="danger" class="scroll-mt-24 rounded-2xl border border-rose-200 bg-rose-50/40 p-6">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-100 text-rose-600"><i data-lucide="triangle-alert" class="h-4.5 w-4.5"></i></span>
                    <h2 class="font-display text-lg font-semibold text-rose-900">Danger zone</h2>
                </div>
                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-rose-700/90">Permanently delete your account, datasets, and wallet history. This cannot be undone.</p>
                    <button type="button" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-rose-300 bg-white px-4 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-600 hover:text-white">
                        <i data-lucide="trash-2" class="h-4 w-4"></i> Delete account
                    </button>
                </div>
            </section>

            <div class="flex justify-end gap-3">
                <button type="reset" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Cancel</button>
                <button type="submit" class="prism-spectrum inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                    <i data-lucide="check" class="h-4 w-4"></i> Save settings
                </button>
            </div>
        </div>
    </form>
@endsection
