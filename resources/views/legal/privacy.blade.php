@extends('layouts.app', ['theme' => 'light'])

@section('title', 'Privacy Policy — AI Pro')

@section('content')
    <article class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-semibold tracking-tight text-ink">Privacy Policy</h1>
        <p class="mt-3 text-sm text-ink-muted">Last updated: {{ date('F j, Y') }}</p>
        <div class="mt-8 space-y-5 text-sm leading-relaxed text-ink-muted">
            <p>Student verification submissions collect only the fields required to evaluate eligibility: full name, email address, institution, date of birth, country code, and optional proof of enrollment.</p>
            <p>Enrollment documents uploaded in production are stored privately in encrypted S3-compatible object storage (Supabase Storage) and accessed solely by authorized reviewers.</p>
            <p>Newsletter email subscriptions are used only for AI Pro product release notes and student program announcements. You may unsubscribe at any time.</p>
        </div>
    </article>
@endsection
