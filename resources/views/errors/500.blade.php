@extends('layouts.app', ['theme' => 'light'])

@section('title', '500 — Server Error | AI Pro')

@section('content')
    <section class="mx-auto max-w-lg px-4 py-24 text-center">
        <p class="text-sm font-semibold text-rose-600">Error 500</p>
        <h1 class="mt-2 text-4xl font-semibold tracking-tight text-ink">Something went wrong</h1>
        <p class="mt-3 text-sm text-ink-muted">Our server hit an unexpected error. Please try again in a moment.</p>
        <a href="{{ route('home') }}" class="mt-7 inline-flex rounded-full bg-brand-600 px-7 py-3 text-sm font-semibold text-white hover:bg-brand-700">Return home</a>
    </section>
@endsection
