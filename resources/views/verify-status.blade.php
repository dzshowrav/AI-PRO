@extends('layouts.app', ['theme' => 'light'])

@section('title', 'Verification Status — '.$verification->reference_code)

@section('content')
    <section class="mx-auto max-w-2xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        @if(session('status_message'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('status_message') }}
            </div>
        @endif

        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-soft sm:p-10 text-center">
            @if($verification->status === 'verified')
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 text-2xl font-bold">
                    &#10003;
                </div>
                <span class="mt-4 inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Verified</span>
                <h1 class="mt-3 text-3xl font-medium tracking-tight text-ink">You're verified for {{ $verification->plan->name }}!</h1>
                <p class="mt-2 text-sm text-ink-muted">Your academic status matched automatically via <strong class="text-ink">{{ $verification->university_domain }}</strong>.</p>
            @elseif($verification->status === 'rejected')
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-rose-100 text-rose-700 text-2xl font-bold">
                    &times;
                </div>
                <span class="mt-4 inline-flex rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">Needs Attention</span>
                <h1 class="mt-3 text-3xl font-medium tracking-tight text-ink">Verification could not be completed</h1>
                <p class="mt-2 text-sm text-ink-muted">{{ $verification->notes ?: 'Please resubmit with a clearer dated proof of enrollment document.' }}</p>
            @else
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-700 text-2xl font-bold">
                    &#8987;
                </div>
                <span class="mt-4 inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">Pending Review</span>
                <h1 class="mt-3 text-3xl font-medium tracking-tight text-ink">Enrollment proof submitted</h1>
                <p class="mt-2 text-sm text-ink-muted">Our review team checks manual submissions within 24–48 hours. Save your reference code below.</p>
            @endif

            <dl class="mt-8 divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-slate-50 text-left text-sm">
                <div class="flex justify-between gap-4 px-5 py-3.5">
                    <dt class="text-ink-muted">Reference code</dt>
                    <dd class="font-mono font-semibold text-ink">{{ $verification->reference_code }}</dd>
                </div>
                <div class="flex justify-between gap-4 px-5 py-3.5">
                    <dt class="text-ink-muted">Student</dt>
                    <dd class="font-medium text-ink">{{ $verification->full_name }}</dd>
                </div>
                <div class="flex justify-between gap-4 px-5 py-3.5">
                    <dt class="text-ink-muted">Institution</dt>
                    <dd class="font-medium text-ink">{{ $verification->university_name }}</dd>
                </div>
                <div class="flex justify-between gap-4 px-5 py-3.5">
                    <dt class="text-ink-muted">Plan</dt>
                    <dd class="font-medium text-brand-700">{{ $verification->plan->name }} ({{ $verification->plan->storage_label }})</dd>
                </div>
                <div class="flex justify-between gap-4 px-5 py-3.5">
                    <dt class="text-ink-muted">Method</dt>
                    <dd class="font-medium text-ink">{{ str_replace('_', ' ', ucfirst($verification->verification_method)) }}</dd>
                </div>
                @if($verification->document_original_name)
                    <div class="flex justify-between gap-4 px-5 py-3.5">
                        <dt class="text-ink-muted">Document</dt>
                        <dd class="font-medium text-ink truncate max-w-[220px]">{{ $verification->document_original_name }}</dd>
                    </div>
                @endif
            </dl>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
                <a href="{{ route('home') }}" class="rounded-full bg-brand-600 px-7 py-3 text-sm font-semibold text-white hover:bg-brand-700">Back to home</a>
                <a href="{{ route('plans.index') }}" class="rounded-full border border-slate-300 px-7 py-3 text-sm font-semibold text-ink hover:bg-slate-50">Compare all plans</a>
            </div>
        </div>
    </section>
@endsection
