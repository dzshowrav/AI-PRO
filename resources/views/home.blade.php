@extends('layouts.app', ['theme' => 'light'])

@section('title', 'AI Pro for Students — 1 Year Free Study Plan')
@section('description', 'Unlock frontier AI reasoning, interactive visualizations, personalized study notebooks, live voice sessions, and 2 TB cloud storage free for 1 year.')

@section('content')
    <div x-data="promptModal" class="pb-16 md:pb-0">
        {{-- 1. HERO SECTION --}}
        <section class="mx-auto max-w-6xl px-4 pt-12 pb-10 text-center sm:px-6 md:pt-20 md:pb-16 lg:px-8">
            <h1 class="mx-auto max-w-4xl text-4xl font-medium tracking-[-0.03em] leading-[1.05] text-ink sm:text-6xl lg:text-[80px]">
                AI Pro:<br>
                1 year <span class="ai-accent-text">free</span> for students.
            </h1>

            <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-ink-muted sm:text-lg">
                Study faster with structured course notebooks, interactive visualizations, and real-time voice tutoring.
                Claim higher reasoning limits, 2 TB of encrypted cloud storage, and research tools built for campus life.
            </p>

            <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <a
                    href="{{ route('verify.create', array_merge(['plan' => 'pro'], $utm)) }}"
                    class="inline-flex w-full sm:w-auto items-center justify-center rounded-full bg-brand-600 px-8 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700"
                >
                    Claim free student plan
                </a>
                <a
                    href="{{ route('plans.index') }}"
                    class="inline-flex w-full sm:w-auto items-center justify-center rounded-full border border-slate-300 bg-white px-7 py-3.5 text-sm font-semibold text-ink transition hover:border-brand-600 hover:text-brand-700"
                >
                    Compare all plans
                </a>
            </div>

            {{-- Dark Rounded Showcase Card --}}
            <div class="relative mt-10 overflow-hidden rounded-3xl bg-obsidian-900 shadow-2xl sm:mt-14 sm:rounded-4xl">
                <img
                    src="{{ asset('images/hero-showcase.jpg') }}"
                    alt="Abstract glowing sapphire and indigo 3D orb representing AI Pro reasoning"
                    class="h-[340px] w-full object-cover opacity-85 sm:h-[480px] lg:h-[540px]"
                    loading="eager"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/35 to-black/45"></div>
                <div class="absolute inset-0 flex flex-col items-center justify-between px-6 py-10 text-white sm:py-14">
                    <div class="flex flex-col items-center gap-2">
                        <span class="rounded-full border border-white/20 bg-white/10 px-4 py-1 text-xs font-medium uppercase tracking-[0.18em] text-brand-100 backdrop-blur-sm">
                            Student Membership
                        </span>
                        <p class="mt-2 text-3xl font-semibold tracking-tight sm:text-5xl">AI PRO</p>
                    </div>
                    <x-brand-mark size="w-14 h-14 sm:w-16 sm:h-16" :dark="true" class="drop-shadow-2xl" />
                    <h2 class="max-w-2xl text-2xl font-medium tracking-tight sm:text-4xl">
                        Claim your student membership at zero charge
                    </h2>
                </div>
            </div>
        </section>

        {{-- 2. CENTERED ANCHOR PILL TABS --}}
        <nav aria-label="Section shortcuts" class="sticky top-16 z-30 border-y border-slate-100 bg-white/90 py-3 backdrop-blur-md">
            <div class="mx-auto flex max-w-4xl items-center justify-start gap-2 overflow-x-auto px-4 no-scrollbar sm:justify-center">
                <a href="#visualize" class="shrink-0 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-medium text-ink transition hover:border-brand-600 hover:bg-brand-50 hover:text-brand-700 sm:text-sm">Visualizations</a>
                <a href="#study-tools" class="shrink-0 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-medium text-ink transition hover:border-brand-600 hover:bg-brand-50 hover:text-brand-700 sm:text-sm">Study Tools</a>
                <a href="#more-power" class="shrink-0 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-medium text-ink transition hover:border-brand-600 hover:bg-brand-50 hover:text-brand-700 sm:text-sm">Live Features</a>
                <a href="#prompts" class="shrink-0 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-medium text-ink transition hover:border-brand-600 hover:bg-brand-50 hover:text-brand-700 sm:text-sm">Prompts</a>
                <a href="#plans" class="shrink-0 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-medium text-ink transition hover:border-brand-600 hover:bg-brand-50 hover:text-brand-700 sm:text-sm">Plans</a>
                <a href="#faq" class="shrink-0 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-medium text-ink transition hover:border-brand-600 hover:bg-brand-50 hover:text-brand-700 sm:text-sm">FAQ</a>
            </div>
        </nav>

        {{-- 3. INTERACTIVE VISUALIZATIONS CAROUSEL (5 slides) --}}
        <section id="visualize" x-data="carousel({{ $visualizeSlides->count() }})" class="mx-auto max-w-6xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-medium tracking-tight leading-tight text-ink sm:text-5xl">
                    Turn knowledge into <span class="ai-accent-text">insight</span>
                </h2>
                <p class="mt-4 text-base text-ink-muted sm:text-lg">
                    Read and understand coursework deeper—explore how difficult concepts behave with interactive visual breakdowns.
                </p>
            </div>

            <div class="relative mt-12 overflow-hidden rounded-3xl bg-obsidian-900 text-white shadow-2xl sm:rounded-4xl">
                @foreach($visualizeSlides as $index => $slide)
                    <div
                        x-show="current === {{ $index }}"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="grid grid-cols-1 items-center lg:grid-cols-12"
                        @if($index !== 0) x-cloak @endif
                    >
                        <div class="relative aspect-[16/10] w-full overflow-hidden lg:col-span-7">
                            <img src="{{ asset(ltrim($slide->image_path, '/')) }}" alt="{{ $slide->title }}" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent lg:bg-gradient-to-r lg:from-transparent lg:to-obsidian-900/90"></div>
                        </div>
                        <div class="flex flex-col justify-center p-7 sm:p-10 lg:col-span-5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-brand-600/25 px-3 py-1 text-xs font-medium text-brand-400">
                                    {{ $slide->badge }}
                                </span>
                                @if(!empty($slide->meta['tag']))
                                    <span class="rounded-full border border-white/15 px-3 py-1 text-xs text-gray-300">
                                        {{ $slide->meta['tag'] }}
                                    </span>
                                @endif
                            </div>
                            <h3 class="mt-5 text-2xl font-medium tracking-tight sm:text-3xl">{{ $slide->title }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-gray-300 sm:text-base">{{ $slide->description }}</p>
                            <div class="mt-6 flex items-center gap-3">
                                <button type="button" @click="prev()" aria-label="Previous slide" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/20 text-white transition hover:bg-white/10">
                                    &larr;
                                </button>
                                <button type="button" @click="next()" aria-label="Next slide" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/20 text-white transition hover:bg-white/10">
                                    &rarr;
                                </button>
                                <span class="ml-2 text-xs text-gray-400" x-text="`${current + 1} / ${total}`"></span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex items-center justify-center gap-2">
                @foreach($visualizeSlides as $index => $slide)
                    <button
                        type="button"
                        @click="go({{ $index }})"
                        aria-label="Go to slide {{ $index + 1 }}"
                        :class="current === {{ $index }} ? 'w-7 bg-brand-600' : 'w-2 bg-slate-300 hover:bg-slate-400'"
                        class="h-2 rounded-full transition-all"
                    ></button>
                @endforeach
            </div>
        </section>

        {{-- 4. PERSONALIZED STUDY TOOLS (4 slides) --}}
        <section id="study-tools" x-data="carousel({{ $studyToolSlides->count() }})" class="bg-slate-50/70 py-20 lg:py-28">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-3xl font-medium tracking-tight leading-tight text-ink sm:text-5xl">
                        Learn your way with <span class="ai-accent-text">personalized study tools</span>
                    </h2>
                    <p class="mt-4 text-base text-ink-muted sm:text-lg">
                        Upload your own course materials to build a smart notebook and receive a custom learning plan tuned to your schedule.
                    </p>
                </div>

                <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($studyToolSlides as $index => $tool)
                        <button
                            type="button"
                            @click="go({{ $index }})"
                            :class="current === {{ $index }} ? 'border-brand-600 ring-2 ring-brand-600/20 shadow-soft' : 'border-slate-200 hover:border-slate-300'"
                            class="group flex flex-col overflow-hidden rounded-3xl border bg-white text-left transition"
                        >
                            <div class="aspect-[16/10] w-full overflow-hidden bg-brand-50">
                                <img src="{{ asset(ltrim($tool->image_path, '/')) }}" alt="{{ $tool->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                <span class="w-fit rounded-full bg-brand-50 px-2.5 py-0.5 text-[11px] font-semibold text-brand-700">{{ $tool->badge }}</span>
                                <h3 class="mt-3 text-lg font-semibold text-ink">{{ $tool->title }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $tool->description }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>

                <div class="mt-6 flex items-center justify-center gap-2">
                    @foreach($studyToolSlides as $index => $tool)
                        <button
                            type="button"
                            @click="go({{ $index }})"
                            aria-label="Highlight tool {{ $index + 1 }}"
                            :class="current === {{ $index }} ? 'w-7 bg-brand-600' : 'w-2 bg-slate-300 hover:bg-slate-400'"
                            class="h-2 rounded-full transition-all"
                        ></button>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 5. MORE POWER FROM AI PRO (3 slides) --}}
        <section id="more-power" x-data="carousel({{ $morePowerSlides->count() }})" class="mx-auto max-w-6xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-medium tracking-tight leading-tight text-ink sm:text-5xl">
                    Get <span class="ai-accent-text">even more</span> from AI Pro
                </h2>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 lg:grid-cols-3">
                @foreach($morePowerSlides as $index => $slide)
                    <div
                        @click="go({{ $index }})"
                        :class="current === {{ $index }} ? 'border-brand-600 shadow-soft' : 'border-slate-200'"
                        class="cursor-pointer overflow-hidden rounded-3xl border bg-white transition hover:border-brand-400"
                    >
                        <div class="aspect-[16/10] w-full overflow-hidden bg-slate-100">
                            <img src="{{ asset(ltrim($slide->image_path, '/')) }}" alt="{{ $slide->title }}" class="h-full w-full object-cover">
                        </div>
                        <div class="p-6 text-center">
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-ink-muted">{{ $slide->badge }}</span>
                            <h3 class="mt-3 text-xl font-semibold text-ink">{{ $slide->title }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $slide->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 6. STUDY SMARTER PROMPT HELPER (3-col desktop / stacked mobile) --}}
        <section id="prompts" class="mx-auto max-w-6xl px-4 pb-20 sm:px-6 lg:px-8 lg:pb-28">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-medium tracking-tight leading-tight text-ink sm:text-5xl">
                    Study smarter with <span class="ai-accent-text">AI Pro</span>
                </h2>
                <p class="mt-4 text-base text-ink-muted">
                    Tap any example prompt below to preview a structured response and copy it straight into your workflow.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-3">
                @foreach(['homework', 'exam_prep', 'writing'] as $categoryKey)
                    @php($items = $promptsByCategory->get($categoryKey, collect()))
                    @if($items->isNotEmpty())
                        <div class="flex flex-col">
                            <h3 class="text-xl font-semibold text-ink">{{ $items->first()->category_title }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-muted min-h-[60px]">
                                {{ $items->first()->category_description }}
                            </p>
                            <div class="mt-5 flex flex-col gap-3">
                                @foreach($items as $prompt)
                                    <button
                                        type="button"
                                        @click="show(@js($prompt->category_title), @js($prompt->prompt_text), @js($prompt->sample_response))"
                                        class="group flex items-start justify-between gap-3 rounded-2xl bg-brand-50 px-4 py-4 text-left text-sm font-medium text-ink transition hover:bg-brand-100"
                                    >
                                        <span>{{ $prompt->prompt_text }}</span>
                                        <span class="mt-0.5 shrink-0 text-brand-600 transition group-hover:translate-x-0.5">&rarr;</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>

        {{-- 7. DARK PLAN COMPARISON TEASER (mirrors one.google.com/about/google-ai-plans/) --}}
        <section id="plans" x-data="{ billing: 'annual' }" class="bg-black py-20 text-white lg:py-28">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="rounded-full border border-brand-400/30 bg-brand-600/15 px-4 py-1 text-xs font-semibold uppercase tracking-wider text-brand-400">
                        Cloud Storage + AI
                    </span>
                    <h2 class="mt-5 text-3xl font-medium tracking-tight sm:text-5xl">
                        Find the <span class="ai-accent-text-dark">AI Pro plan</span> for you
                    </h2>
                    <div class="mt-8 inline-flex rounded-full border border-white/15 bg-obsidian-850 p-1">
                        <button
                            type="button"
                            @click="billing = 'monthly'"
                            :class="billing === 'monthly' ? 'bg-brand-600 text-white' : 'text-gray-300 hover:text-white'"
                            class="rounded-full px-5 py-2 text-sm font-medium transition"
                        >
                            Monthly
                        </button>
                        <button
                            type="button"
                            @click="billing = 'annual'"
                            :class="billing === 'annual' ? 'bg-brand-600 text-white' : 'text-gray-300 hover:text-white'"
                            class="rounded-full px-5 py-2 text-sm font-medium transition"
                        >
                            Annual <span class="ml-1 text-xs opacity-85">Save 17%</span>
                        </button>
                    </div>
                </div>

                <div class="mt-12 grid grid-cols-1 gap-6 lg:grid-cols-3">
                    @foreach($plans as $plan)
                        <div
                            x-data="{ showFeatures: {{ $plan->is_featured ? 'true' : 'false' }} }"
                            class="relative flex flex-col rounded-3xl border p-7 transition {{ $plan->is_featured ? 'border-brand-500/70 bg-gradient-to-b from-brand-600/20 via-obsidian-850 to-obsidian-900 shadow-glow' : 'border-white/15 bg-obsidian-900' }}"
                        >
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="whitespace-nowrap rounded-full bg-white px-3 py-1 text-[11px] font-semibold text-ink">{{ $plan->model_badge }}</span>
                                @if($plan->badge)
                                    <span class="whitespace-nowrap rounded-full bg-brand-600/25 px-3 py-1 text-[11px] font-semibold text-brand-400">{{ $plan->badge }}</span>
                                @endif
                            </div>

                            <h3 class="mt-5 text-3xl font-semibold tracking-tight {{ $plan->is_featured ? 'text-brand-400' : 'text-white' }}">{{ $plan->name }}</h3>

                            <div class="mt-4">
                                <p class="text-2xl font-semibold text-white">
                                    <span x-show="billing === 'monthly'">${{ number_format($plan->monthly_price, 2) }}/mo</span>
                                    <span x-show="billing === 'annual'" x-cloak>${{ number_format($plan->annual_monthly_equivalent, 2) }}/mo</span>
                                </p>
                                <p class="mt-1 text-sm text-brand-400 font-medium">
                                    Student promo: {{ $plan->student_price == 0 ? '$0 / first 12 mo' : '$'.number_format($plan->student_price, 2).'/mo' }}
                                </p>
                                <p class="mt-1 text-sm text-gray-300">{{ $plan->storage_label }}</p>
                            </div>

                            <p class="mt-4 text-sm leading-relaxed text-gray-300">{{ $plan->tagline }}</p>

                            <a
                                href="{{ route('verify.create', array_merge(['plan' => $plan->slug], $utm)) }}"
                                class="mt-6 inline-flex w-full items-center justify-center rounded-full px-6 py-3 text-sm font-semibold transition {{ $plan->is_featured ? 'bg-brand-600 text-white hover:bg-brand-700' : 'border border-white/20 text-white hover:bg-white/10' }}"
                            >
                                {{ $plan->cta_label }} &rarr;
                            </a>

                            <button
                                type="button"
                                @click="showFeatures = !showFeatures"
                                class="mt-5 flex items-center justify-between text-xs font-semibold text-brand-400 hover:text-brand-100"
                            >
                                <span x-text="showFeatures ? 'Hide plan features' : 'See plan features'"></span>
                                <span x-text="showFeatures ? '−' : '+'"></span>
                            </button>

                            <ul x-show="showFeatures" x-transition class="mt-4 space-y-2.5 text-sm text-gray-300">
                                @foreach($plan->features as $feature)
                                    <li class="flex items-start gap-2.5">
                                        <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-400"></span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            @if($plan->terms_note)
                                <p class="mt-auto pt-5 text-[11px] leading-relaxed text-gray-500">{{ $plan->terms_note }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-10 text-center">
                    <a href="{{ route('plans.index') }}" class="text-sm font-medium text-brand-400 underline underline-offset-4 hover:text-white">
                        Open full feature matrix &rarr;
                    </a>
                </div>
            </div>
        </section>

        {{-- 8. SECONDARY CTA --}}
        <section class="mx-auto max-w-4xl px-4 py-20 text-center sm:px-6 lg:px-8">
            <h2 class="text-3xl font-medium tracking-tight text-ink sm:text-5xl">
                Ready to level up how you <span class="ai-accent-text">learn?</span>
            </h2>
            <p class="mt-4 text-base text-ink-muted">
                Claim your 1-year AI Pro student membership today at no cost.
            </p>
            <div class="mt-7">
                <a href="{{ route('verify.create', array_merge(['plan' => 'pro'], $utm)) }}" class="inline-flex items-center justify-center rounded-full bg-brand-600 px-8 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                    Claim free student plan
                </a>
            </div>
        </section>

        {{-- 9. FAQ ACCORDION WITH LIVE SEARCH --}}
        <section id="faq" x-data="faqList(@js($faqs->map(fn($f) => ['id' => $f->id, 'question' => $f->question, 'answer' => $f->answer])->values()))" class="mx-auto max-w-3xl px-4 pb-16 sm:px-6 lg:px-8">
            <h2 class="text-center text-3xl font-medium tracking-tight text-ink sm:text-4xl">
                Frequently asked questions
            </h2>

            <div class="mt-6">
                <label for="faq-search" class="sr-only">Search frequently asked questions</label>
                <input
                    id="faq-search"
                    type="search"
                    x-model="search"
                    placeholder="Filter questions (e.g., eligibility, cancel, storage)..."
                    class="w-full rounded-full border border-slate-200 bg-slate-50 px-5 py-3 text-sm text-ink placeholder:text-ink-subtle focus:border-brand-600 focus:bg-white focus:outline-none"
                >
            </div>

            <div class="mt-8 divide-y divide-slate-200 border-y border-slate-200">
                <template x-for="(item, idx) in filtered" :key="item.id">
                    <div>
                        <button
                            type="button"
                            @click="toggle(idx)"
                            :aria-expanded="openIndex === idx"
                            class="flex w-full items-center justify-between gap-4 py-5 text-left text-base font-medium text-ink transition hover:text-brand-700"
                        >
                            <span x-text="item.question"></span>
                            <svg
                                :class="openIndex === idx ? 'rotate-180 text-brand-600' : 'text-ink-muted'"
                                class="h-5 w-5 shrink-0 transition-transform"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="openIndex === idx" x-transition class="pb-5 text-sm leading-relaxed text-ink-muted" x-text="item.answer"></div>
                    </div>
                </template>
                <p x-show="filtered.length === 0" class="py-8 text-center text-sm text-ink-muted">
                    No matching questions found. Try another keyword.
                </p>
            </div>

            <p class="mt-8 text-center text-xs leading-relaxed text-ink-muted">
                Available only to eligible higher-education students 18+. Verification required via academic email or enrollment proof.
                Unless cancelled before the end of the 12-month promotional window, plans transition to standard monthly billing.
                <a href="{{ route('terms') }}" class="underline hover:text-brand-600">Full terms apply.</a>
            </p>
        </section>

        {{-- PROMPT PREVIEW MODAL (centered desktop / bottom sheet mobile) --}}
        <div
            x-cloak
            x-show="open"
            @keydown.escape.window="close()"
            class="fixed inset-0 z-50 flex items-end justify-center bg-black/60 p-0 backdrop-blur-sm sm:items-center sm:p-4"
            role="dialog"
            aria-modal="true"
            aria-label="Prompt preview"
        >
            <div @click.outside="close()" x-transition class="w-full max-w-xl rounded-t-3xl bg-white p-6 shadow-2xl sm:rounded-3xl sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700" x-text="category"></span>
                        <h3 class="mt-3 text-lg font-semibold text-ink" x-text="promptText"></h3>
                    </div>
                    <button type="button" @click="close()" aria-label="Close modal" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-ink-muted hover:bg-slate-100">
                        &times;
                    </button>
                </div>

                <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Sample AI Pro Response</p>
                    <pre class="mt-2 whitespace-pre-wrap font-sans text-sm leading-relaxed text-ink" x-text="sampleResponse"></pre>
                </div>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button type="button" @click="copyPrompt()" class="rounded-full border border-slate-300 px-5 py-2.5 text-sm font-semibold text-ink hover:bg-slate-50" x-text="copied ? 'Copied!' : 'Copy prompt'"></button>
                    <a href="{{ route('verify.create', ['plan' => 'pro']) }}" class="inline-flex items-center justify-center rounded-full bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                        Claim plan to try live
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('mobile-bar')
    {{-- Sticky mobile bottom bar mirroring one.google.com mobile UX --}}
    <div class="fixed inset-x-0 bottom-0 z-30 flex items-center justify-between border-t border-slate-200 bg-white/95 px-4 py-3 backdrop-blur-md md:hidden">
        <a href="#plans" class="text-sm font-medium text-ink flex items-center gap-1">
            Explore plans <span aria-hidden="true">&darr;</span>
        </a>
        <a href="{{ route('verify.create', ['plan' => 'pro']) }}" class="rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm">
            Claim free plan
        </a>
    </div>
@endpush
