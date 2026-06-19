@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    @php
        $profile = $user->profile;
        $verified = $user->isVerified();
        $genders = ['Prefer not to say', 'Male', 'Female', 'Other'];
    @endphp

    <div>
        <h1 class="font-display text-3xl font-semibold tracking-tight text-slate-900">Profile</h1>
        <p class="mt-1 text-sm text-slate-500">This information appears on your collections, reviews, and sales.</p>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-7 grid grid-cols-1 gap-6 lg:grid-cols-3">
        @csrf
        @method('PUT')

        <div class="lg:col-span-1">
            <div class="rounded-2xl border border-slate-200/70 bg-white p-6 text-center shadow-card">
                <div class="relative mx-auto h-28 w-28">
                    @if ($profile?->picture_url)
                        <img src="{{ $profile->picture_url }}" alt="Avatar" class="h-28 w-28 rounded-full object-cover shadow-glow">
                    @else
                        <div class="dc-spectrum flex h-28 w-28 items-center justify-center rounded-full text-3xl font-semibold text-white shadow-glow">{{ strtoupper(mb_substr($user->name, 0, 2)) }}</div>
                    @endif
                    <label class="absolute bottom-1 right-1 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border-2 border-white bg-slate-900 text-white transition hover:bg-slate-700">
                        <i data-lucide="camera" class="h-4 w-4"></i>
                        <input type="file" name="image" accept="image/*" class="hidden">
                    </label>
                </div>
                <p class="mt-4 font-display text-lg font-semibold text-slate-900">{{ $user->name }}</p>
                <p class="text-sm text-slate-500">{{ $user->email }}</p>
                @if ($verified)
                    <span class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                        <i data-lucide="badge-check" class="h-3.5 w-3.5"></i> Verified seller
                    </span>
                @else
                    <a href="{{ route('verification.index') }}" class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700 transition hover:bg-amber-100">
                        <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i> Get verified
                    </a>
                @endif
                <p class="mt-4 text-xs text-slate-400">JPG or PNG, up to 2MB.</p>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-card">
                <h2 class="font-display text-lg font-semibold text-slate-900">Personal details</h2>
                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Full name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                        @error('name')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                        @error('email')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Phone</label>
                        <input type="tel" name="phone_number" value="{{ old('phone_number', $profile?->phone_number) }}" placeholder="+62 812 0000 0000" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Gender</label>
                        <select name="gender" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                            @foreach ($genders as $g)
                                <option value="{{ $g }}" @selected(old('gender', $profile?->gender) === $g)>{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Date of birth</label>
                        <input type="date" name="dob" value="{{ old('dob', optional($profile?->dob)->format('Y-m-d')) }}" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Address</label>
                        <textarea name="address" rows="2" placeholder="Street, city, postal code" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">{{ old('address', $profile?->address) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Cancel</a>
                <button type="submit" class="dc-spectrum inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                    <i data-lucide="check" class="h-4 w-4"></i> Save changes
                </button>
            </div>
        </div>
    </form>
@endsection
