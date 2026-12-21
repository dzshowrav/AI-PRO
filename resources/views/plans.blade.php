@extends('layouts.app', ['theme' => 'dark'])

@section('title', 'AI Pro Plans & Pricing — Cloud Storage & Student Offers')
@section('description', 'Compare AI Plus, AI Pro, and AI Ultra plans side by side. Includes student 1-year offers, cloud storage, and priority AI access.')

@section('content')
    <div x-data="{ billing: 'monthly' }" class="pb-16 md:pb-0">
        {{-- HERO --}}
        <section class="mx-auto max-w-6xl px-4 pt-14 pb-12 text-center sm:px-6 md:pt-24 lg:px-8">
            <span class="inline-flex rounded-full border border-brand-400/30 bg-brand-600/15 px-4 py-1 text-xs font-semibold text-brand-400">
                Students get 1 year of AI Pro free
            </span>
            <h1 class="mx-auto mt-6 max-w-4xl text-4xl font-bold tracking-[-0.03em] leading-[1.06] text-white sm:text-6xl lg:text-7xl">
                Make everyday work faster with <span class="ai-accent-text-dark">AI Pro plans</span>
            </h1>
            <p class="mx-auto mt-5 max-w-2xl text-base text-gray-300 sm:text-lg">
                Pick the tier that fits your study load, creative projects, and engineering stack — all backed by encrypted cloud storage.
            </p>

            <div class="mt-8 inline-flex rounded-full border border-white/15 bg-obsidian-850 p-1">
                <button
                    type="button"
                    @click="billing = 'monthly'"
                    :class="billing === 'monthly' ? 'bg-brand-600 text-white' : 'text-gray-300 hover:text-white'"
                    class="rounded-full px-6 py-2 text-sm font-medium transition"
                >
                    Monthly billing
                </button>
                <button
                    type="button"
                    @click="billing = 'annual'"
                    :class="billing === 'annual' ? 'bg-brand-600 text-white' : 'text-gray-300 hover:text-white'"
                    class="rounded-full px-6 py-2 text-sm font-medium transition"
                >
                    Annual billing (Save 17%)
                </button>
            </div>
        </section>

        {{-- 3-TIER PLAN CARDS --}}
        <section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                @foreach($plans as $plan)
                    <div class="flex flex-col rounded-3xl border p-8 {{ $plan->is_featured ? 'border-brand-500/80 bg-gradient-to-b from-brand-600/20 via-obsidian-850 to-obsidian-900 shadow-glow' : 'border-white/15 bg-obsidian-900' }}">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="whitespace-nowrap rounded-full bg-white px-3 py-1 text-[11px] font-semibold text-ink">{{ $plan->model_badge }}</span>
                            @if($plan->badge)
                                <span class="whitespace-nowrap rounded-full bg-brand-600/25 px-3 py-1 text-[11px] font-semibold text-brand-400">{{ $plan->badge }}</span>
                            @endif
                        </div>
                        <h2 class="mt-5 text-3xl font-semibold {{ $plan->is_featured ? 'text-brand-400' : 'text-white' }}">{{ $plan->name }}</h2>
                        <div class="mt-4">
                            <p class="text-3xl font-bold text-white">
                                <span x-show="billing === 'monthly'">${{ number_format($plan->monthly_price, 2) }}<span class="text-base font-normal text-gray-400">/mo</span></span>
                                <span x-show="billing === 'annual'" x-cloak>${{ number_format($plan->annual_price, 2) }}<span class="text-base font-normal text-gray-400">/yr</span></span>
                            </p>
                            <p class="mt-1 text-sm text-gray-300">{{ $plan->storage_label }}</p>
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-gray-300">{{ $plan->tagline }}</p>

                        <a
                            href="{{ route('verify.create', ['plan' => $plan->slug]) }}"
                            class="mt-7 inline-flex w-full items-center justify-center rounded-full px-6 py-3 text-sm font-semibold transition {{ $plan->is_featured ? 'bg-brand-600 text-white hover:bg-brand-700' : 'bg-white/10 text-white hover:bg-white/20' }}"
                        >
                            {{ $plan->cta_label }} &rarr;
                        </a>

                        <ul class="mt-6 space-y-3 text-sm text-gray-300">
                            @foreach($plan->features as $feature)
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-400"></span>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- FEATURE MATRIX (Table on desktop / Cards on mobile) --}}
        <section class="mx-auto max-w-6xl px-4 pb-20 sm:px-6 lg:px-8">
            <h2 class="text-center text-3xl font-medium text-white sm:text-4xl">Compare capabilities</h2>

            {{-- Desktop Table --}}
            <div class="mt-10 hidden overflow-hidden rounded-3xl border border-white/15 bg-obsidian-900 md:block">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-white/10 bg-obsidian-850 text-gray-200">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Feature</th>
                            <th class="px-6 py-4 font-semibold">AI Plus</th>
                            <th class="px-6 py-4 font-semibold text-brand-400">AI Pro (Featured)</th>
                            <th class="px-6 py-4 font-semibold">AI Ultra</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach($matrix as $row)
                            <tr class="hover:bg-white/[0.03]">
                                <td class="px-6 py-4 font-medium text-gray-100">{{ $row['feature'] }}</td>
                                <td class="px-6 py-4 text-gray-300">{{ $row['plus'] }}</td>
                                <td class="px-6 py-4 font-medium text-brand-400">{{ $row['pro'] }}</td>
                                <td class="px-6 py-4 text-gray-300">{{ $row['ultra'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Stacked Cards --}}
            <div class="mt-8 space-y-4 md:hidden">
                @foreach($matrix as $row)
                    <div class="rounded-2xl border border-white/15 bg-obsidian-900 p-4">
                        <p class="font-semibold text-white">{{ $row['feature'] }}</p>
                        <div class="mt-3 grid grid-cols-3 gap-2 text-xs">
                            <div class="rounded-xl bg-white/5 p-2">
                                <p class="text-gray-400">Plus</p>
                                <p class="mt-1 font-medium text-gray-100">{{ $row['plus'] }}</p>
                            </div>
                            <div class="rounded-xl bg-brand-600/20 p-2 border border-brand-500/40">
                                <p class="text-brand-400">Pro</p>
                                <p class="mt-1 font-semibold text-white">{{ $row['pro'] }}</p>
                            </div>
                            <div class="rounded-xl bg-white/5 p-2">
                                <p class="text-gray-400">Ultra</p>
                                <p class="mt-1 font-medium text-gray-100">{{ $row['ultra'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- FAQ --}}
        <section x-data="faqList(@js($faqs->map(fn($f) => ['id' => $f->id, 'question' => $f->question, 'answer' => $f->answer])->values()))" class="mx-auto max-w-3xl px-4 pb-20 sm:px-6 lg:px-8">
            <h2 class="text-center text-3xl font-medium text-white">Frequently asked questions</h2>
            <div class="mt-8 divide-y divide-white/10 border-y border-white/10">
                <template x-for="(item, idx) in filtered" :key="item.id">
                    <div>
                        <button type="button" @click="toggle(idx)" :aria-expanded="openIndex === idx" class="flex w-full items-center justify-between gap-4 py-5 text-left text-base font-medium text-white hover:text-brand-400">
                            <span x-text="item.question"></span>
                            <span x-text="openIndex === idx ? '−' : '+'" class="text-xl text-brand-400"></span>
                        </button>
                        <div x-show="openIndex === idx" x-transition class="pb-5 text-sm leading-relaxed text-gray-300" x-text="item.answer"></div>
                    </div>
                </template>
            </div>
        </section>

        {{-- STAY UP TO DATE NEWSLETTER BAND --}}
        <section class="bg-obsidian-700 py-16">
            <div class="mx-auto max-w-xl px-4 text-center sm:px-6">
                <h2 class="text-2xl font-medium text-white sm:text-3xl">Stay up to date with AI Pro</h2>
                <p class="mt-2 text-sm text-gray-300">Get release notes, new student perks, and early lab invites.</p>

                @if(session('newsletter_status'))
                    <p class="mt-4 rounded-2xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-300">
                        {{ session('newsletter_status') }}
                    </p>
                @endif

                <form method="POST" action="{{ route('newsletter.store') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
                    @csrf
                    <input type="hidden" name="source_page" value="plans">
                    <label for="newsletter-email" class="sr-only">Email address</label>
                    <input
                        id="newsletter-email"
                        type="email"
                        name="email"
                        required
                        value="{{ old('email') }}"
                        placeholder="you@university.edu"
                        class="flex-1 rounded-full border border-white/20 bg-obsidian-900 px-5 py-3 text-sm text-white placeholder:text-gray-400 focus:border-brand-400 focus:outline-none"
                    >
                    <button type="submit" class="rounded-full bg-brand-600 px-7 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
                        Subscribe
                    </button>
                </form>
                @error('email')
                    <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>
        </section>
    </div>
@endsection

@push('mobile-bar')
    <div class="fixed inset-x-0 bottom-0 z-30 flex items-center justify-between border-t border-white/10 bg-black/95 px-4 py-3 backdrop-blur-md md:hidden">
        <span class="text-sm font-medium text-gray-200">AI Pro · $0 student</span>
        <a href="{{ route('verify.create', ['plan' => 'pro']) }}" class="rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white">
            Sign up
        </a>
    </div>
@endpush
