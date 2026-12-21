@extends('layouts.app', ['theme' => 'light'])

@section('title', 'Verify Student Status — AI Pro')
@section('description', 'Confirm your university enrollment to unlock the 1-year free AI Pro student plan.')

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="text-center">
            <span class="rounded-full bg-brand-50 px-4 py-1 text-xs font-semibold text-brand-700">Step 1 of 2 · Eligibility Check</span>
            <h1 class="mt-4 text-3xl font-medium tracking-tight text-ink sm:text-5xl">Verify your student status</h1>
            <p class="mt-3 text-sm text-ink-muted sm:text-base">
                Recognized academic email domains (<code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">.edu</code>, <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">.ac.uk</code>, <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">.edu.bd</code>) verify instantly.
                Other emails can attach an enrollment proof for 24–48 hour review.
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('verify.store') }}"
            enctype="multipart/form-data"
            x-data="emailEligibility(@js(old('email', '')))"
            x-init="if (email) check()"
            class="mt-10 rounded-3xl border border-slate-200 bg-white p-6 shadow-soft sm:p-10 space-y-6"
        >
            @csrf
            <input type="hidden" name="utm_source" value="{{ old('utm_source', $utm['utm_source']) }}">
            <input type="hidden" name="utm_medium" value="{{ old('utm_medium', $utm['utm_medium']) }}">
            <input type="hidden" name="utm_campaign" value="{{ old('utm_campaign', $utm['utm_campaign']) }}">
            <input type="hidden" name="landing_variant" value="{{ old('landing_variant', $utm['landing_variant']) }}">

            @if($errors->any())
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-semibold">Please fix the highlighted fields:</p>
                    <ul class="mt-1 list-disc pl-5 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Plan Picker --}}
            <div>
                <label class="block text-sm font-semibold text-ink">Selected plan</label>
                <div class="mt-2.5 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    @foreach($plans as $plan)
                        <label class="cursor-pointer">
                            <input
                                type="radio"
                                name="plan_slug"
                                value="{{ $plan->slug }}"
                                {{ old('plan_slug', $selectedSlug) === $plan->slug ? 'checked' : '' }}
                                class="peer sr-only"
                            >
                            <div class="rounded-2xl border border-slate-200 p-4 transition peer-checked:border-brand-600 peer-checked:bg-brand-50 peer-checked:ring-2 peer-checked:ring-brand-600/20">
                                <p class="font-semibold text-ink">{{ $plan->name }}</p>
                                <p class="mt-0.5 text-xs font-medium text-brand-700">
                                    {{ $plan->student_price == 0 ? '$0 / 12 mo' : '$'.number_format($plan->student_price, 2).'/mo' }}
                                </p>
                                <p class="mt-1 text-[11px] text-ink-muted">{{ $plan->storage_label }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="full_name" class="block text-sm font-medium text-ink">Full legal name</label>
                    <input
                        id="full_name"
                        name="full_name"
                        type="text"
                        required
                        value="{{ old('full_name') }}"
                        placeholder="e.g., Amina Rahman"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-ink focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/15"
                    >
                </div>

                <div>
                    <label for="country_code" class="block text-sm font-medium text-ink">Country / region</label>
                    <select
                        id="country_code"
                        name="country_code"
                        required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-ink focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/15"
                    >
                        @foreach(['US' => 'United States', 'BD' => 'Bangladesh', 'GB' => 'United Kingdom', 'CA' => 'Canada', 'AU' => 'Australia', 'IN' => 'India', 'SG' => 'Singapore'] as $code => $label)
                            <option value="{{ $code }}" {{ old('country_code', 'US') === $code ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-ink">University or personal email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    required
                    x-model="email"
                    @input.debounce.450ms="check()"
                    placeholder="you@university.edu"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-ink focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/15"
                >
                <p x-show="checking" x-cloak class="mt-2 text-xs text-ink-muted">Checking domain eligibility...</p>
                <p
                    x-show="status === 'instant'"
                    x-cloak
                    class="mt-2 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-medium text-emerald-800"
                    x-text="message"
                ></p>
                <p
                    x-show="status === 'document'"
                    x-cloak
                    class="mt-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-medium text-amber-800"
                    x-text="message"
                ></p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="university_name" class="block text-sm font-medium text-ink">University / college name</label>
                    <input
                        id="university_name"
                        name="university_name"
                        type="text"
                        required
                        value="{{ old('university_name') }}"
                        placeholder="e.g., University of Dhaka"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-ink focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/15"
                    >
                </div>

                <div>
                    <label for="date_of_birth" class="block text-sm font-medium text-ink">Date of birth (18+ required)</label>
                    <input
                        id="date_of_birth"
                        name="date_of_birth"
                        type="date"
                        required
                        value="{{ old('date_of_birth') }}"
                        max="{{ now()->subYears(18)->toDateString() }}"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-ink focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/15"
                    >
                </div>
            </div>

            <div>
                <label for="document" class="block text-sm font-medium text-ink">
                    Enrollment proof <span class="text-xs font-normal text-ink-muted">(PDF, JPG, or PNG · max 5 MB · required if email is non-academic)</span>
                </label>
                <input
                    id="document"
                    name="document"
                    type="file"
                    accept=".pdf,.jpg,.jpeg,.png"
                    class="mt-1.5 block w-full rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-3 text-sm text-ink-muted file:mr-4 file:rounded-full file:border-0 file:bg-brand-600 file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-brand-700"
                >
                <p class="mt-1.5 text-[11px] text-ink-muted">Uploaded documents are stored privately via S3-compatible object storage (Supabase Storage in production).</p>
            </div>

            <label class="flex items-start gap-3 text-sm text-ink-muted">
                <input type="checkbox" name="terms_accepted" value="1" {{ old('terms_accepted') ? 'checked' : '' }} required class="mt-1 h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-600">
                <span>
                    I confirm I am 18 or older and currently enrolled at an accredited higher-education institution.
                    I agree to the <a href="{{ route('terms') }}" class="text-brand-700 underline">Terms of Service</a> and <a href="{{ route('privacy') }}" class="text-brand-700 underline">Privacy Policy</a>.
                </span>
            </label>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-brand-600 px-8 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                Verify student status &rarr;
            </button>
        </form>
    </section>
@endsection
