@extends('layouts.app', ['theme' => 'light'])

@section('title', '419 — Session Expired | AI Pro')

@section('content')
    <section class="mx-auto max-w-lg px-4 py-24 text-center">
        <p class="text-sm font-semibold text-amber-600">Error 419</p>
        <h1 class="mt-2 text-4xl font-semibold tracking-tight text-ink">Session expired</h1>
        <p class="mt-3 text-sm text-ink-muted">For your security, this form session timed out. Refresh and try again.</p>
        <a href="{{ url()->previous() ?: route('home') }}" class="mt-7 inline-flex rounded-full bg-brand-600 px-7 py-3 text-sm font-semibold text-white hover:bg-brand-700">Go back</a>
    </section>
@endsection
