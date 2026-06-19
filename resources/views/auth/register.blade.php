@extends('layouts.guest')

@section('title', 'Create account')

@section('content')
    <div class="lg:hidden mb-8 flex items-center gap-3">
        <div class="dc-spectrum flex h-10 w-10 items-center justify-center rounded-xl shadow-glow">
            <i data-lucide="hexagon" class="h-5 w-5 text-white"></i>
        </div>
        <span class="font-display text-lg font-semibold">DataCore</span>
    </div>

    <h1 class="font-display text-2xl font-semibold tracking-tight text-slate-900">Create your account</h1>
    <p class="mt-1.5 text-sm text-slate-500">Start collecting and refining data in minutes.</p>

    @if ($errors->any())
        <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-5" x-data="{ show: false }">
        @csrf
        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Full name</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100"
                   placeholder="Rangga Aditya">
        </div>
        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100"
                   placeholder="you@example.com">
        </div>
        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
            <div class="relative">
                <input :type="show ? 'text' : 'password'" name="password" required
                       class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 pr-11 text-sm shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100"
                       placeholder="At least 8 characters">
                <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                    <i data-lucide="eye" class="h-4 w-4" x-show="!show"></i>
                    <i data-lucide="eye-off" class="h-4 w-4" x-show="show" x-cloak></i>
                </button>
            </div>
        </div>
        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Confirm password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100"
                   placeholder="Re-enter password">
        </div>
        <label class="flex items-start gap-2.5 text-sm text-slate-600">
            <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} class="mt-0.5 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-200">
            <span>I agree to the Terms of Service and Privacy Policy.</span>
        </label>
        <button type="submit" class="dc-spectrum inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
            <i data-lucide="sparkles" class="h-4 w-4"></i> Create account
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Sign in</a>
    </p>
@endsection
