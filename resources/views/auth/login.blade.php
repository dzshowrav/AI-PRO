@extends('layouts.app', ['theme' => 'light'])

@section('title', 'Reviewer Sign In — AI Pro')

@section('content')
    <section class="mx-auto max-w-md px-4 py-16 sm:px-6 lg:py-24">
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-soft">
            <div class="text-center">
                <x-brand-mark size="w-10 h-10" class="mx-auto" />
                <h1 class="mt-4 text-2xl font-semibold text-ink">Reviewer Console</h1>
                <p class="mt-1 text-sm text-ink-muted">Sign in to review student verification requests.</p>
            </div>

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-7 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-ink">Email</label>
                    <input id="email" type="email" name="email" required value="{{ old('email') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-ink">Password</label>
                    <input id="password" type="password" name="password" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                </div>

                <label class="flex items-center gap-2 text-xs text-ink-muted">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600">
                    Remember this browser
                </label>

                <button type="submit" class="w-full rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white hover:bg-brand-700">
                    Sign in
                </button>
            </form>
        </div>
    </section>
@endsection
