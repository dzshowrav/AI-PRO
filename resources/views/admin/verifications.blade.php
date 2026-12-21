@extends('layouts.app', ['theme' => 'light'])

@section('title', 'Student Verifications — Reviewer Console')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-ink">Student Verifications</h1>
                <p class="mt-1 text-sm text-ink-muted">Search, filter, and approve or reject incoming enrollment requests.</p>
            </div>
            <a href="{{ route('verify.create') }}" class="inline-flex w-fit items-center rounded-full border border-slate-300 px-4 py-2 text-xs font-semibold text-ink hover:bg-slate-50">
                + Open student form
            </a>
        </div>

        @if(session('admin_status'))
            <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('admin_status') }}
            </div>
        @endif

        {{-- KPI Cards --}}
        <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-medium text-ink-muted">Total Requests</p>
                <p class="mt-2 text-3xl font-semibold text-ink">{{ $counts['total'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-medium text-emerald-700">Verified</p>
                <p class="mt-2 text-3xl font-semibold text-emerald-700">{{ $counts['verified'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-medium text-amber-700">Pending Review</p>
                <p class="mt-2 text-3xl font-semibold text-amber-700">{{ $counts['pending_review'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-medium text-brand-700">Newsletter</p>
                <p class="mt-2 text-3xl font-semibold text-brand-700">{{ $counts['subscribers'] }}</p>
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('admin.verifications.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Search name, email, school, or reference..."
                class="flex-1 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm focus:border-brand-600 focus:outline-none"
            >
            <select name="status" class="rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All statuses</option>
                <option value="verified" {{ $statusFilter === 'verified' ? 'selected' : '' }}>Verified</option>
                <option value="pending_review" {{ $statusFilter === 'pending_review' ? 'selected' : '' }}>Pending review</option>
                <option value="rejected" {{ $statusFilter === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
            <button type="submit" class="rounded-full bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Filter</button>
        </form>

        {{-- Desktop Table --}}
        <div class="mt-6 hidden overflow-hidden rounded-3xl border border-slate-200 bg-white md:block">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-ink-muted">
                    <tr>
                        <th class="px-5 py-3.5">Reference</th>
                        <th class="px-5 py-3.5">Student</th>
                        <th class="px-5 py-3.5">Institution</th>
                        <th class="px-5 py-3.5">Plan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($verifications as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-mono text-xs font-medium text-ink">
                                <a href="{{ route('verify.show', $item->reference_code) }}" class="hover:text-brand-600 underline">{{ $item->reference_code }}</a>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-ink">{{ $item->full_name }}</p>
                                <p class="text-xs text-ink-muted">{{ $item->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-ink-muted">{{ $item->university_name }}</td>
                            <td class="px-5 py-4 font-medium text-ink">{{ $item->plan->name }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $item->status === 'verified' ? 'bg-emerald-50 text-emerald-700' : ($item->status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ str_replace('_', ' ', ucfirst($item->status)) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <form method="POST" action="{{ route('admin.verifications.update', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="verified">
                                        <button type="submit" class="rounded-full bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.verifications.update', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="rounded-full border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">Reject</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-ink-muted">No matching verification records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="mt-6 space-y-4 md:hidden">
            @forelse($verifications as $item)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-semibold text-ink">{{ $item->full_name }}</p>
                            <p class="text-xs text-ink-muted">{{ $item->email }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $item->status === 'verified' ? 'bg-emerald-50 text-emerald-700' : ($item->status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                            {{ str_replace('_', ' ', ucfirst($item->status)) }}
                        </span>
                    </div>
                    <div class="text-xs text-ink-muted flex justify-between">
                        <span>{{ $item->university_name }}</span>
                        <span class="font-mono">{{ $item->reference_code }}</span>
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('admin.verifications.update', $item) }}" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="verified">
                            <button type="submit" class="w-full rounded-full bg-emerald-600 px-3 py-2 text-xs font-semibold text-white">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('admin.verifications.update', $item) }}" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="w-full rounded-full border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700">Reject</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-ink-muted">No matching verification records found.</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $verifications->links() }}
        </div>
    </section>
@endsection
