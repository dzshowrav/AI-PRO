@extends('layouts.app', ['theme' => 'light'])

@section('title', 'Terms of Service — AI Pro')

@section('content')
    <article class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:px-8 prose-slate">
        <h1 class="text-4xl font-semibold tracking-tight text-ink">Terms of Service</h1>
        <p class="mt-3 text-sm text-ink-muted">Last updated: {{ date('F j, Y') }}</p>
        <div class="mt-8 space-y-5 text-sm leading-relaxed text-ink-muted">
            <p>AI Pro provides promotional student plans exclusively to verified individuals aged 18 or older enrolled at accredited higher-education institutions in supported regions.</p>
            <p>Promotional pricing lasts 12 months from verification approval. Unless cancelled prior to renewal, standard billing rates apply and may be managed at any time in account settings.</p>
            <p>All content, software, visual assets, and copy in this application are original clean-room assets created for demonstration and full-stack architecture verification.</p>
        </div>
    </article>
@endsection
