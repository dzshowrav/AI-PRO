@extends('layouts.app', ['theme' => 'light'])

@section('title', '404 — Page Not Found | AI Pro')

@section('content')
    <section class="mx-auto max-w-lg px-4 py-24 text-center">
        <p class="text-sm font-semibold text-brand-600">Error 404</p>
        <h1 class="mt-2 text-4xl font-semibold tracking-tight text-ink">Page not found</h1>
        <p class="mt-3 text-sm text-ink-muted">The page you are looking for moved or does not exist.</p>
        <a href="{{ route('home') }}" class="mt-7 inline-flex rounded-full bg-brand-600 px-7 py-3 text-sm font-semibold text-white hover:bg-brand-700">Return home</a>
    </section>
@endsection
