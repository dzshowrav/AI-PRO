<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ ($theme ?? 'light') === 'dark' ? 'bg-black text-gray-100' : 'bg-white text-ink' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

        <title>@yield('title', 'AI Pro — Student AI Plans & Study Workspace')</title>
        <meta name="description" content="@yield('description', 'Claim your free 1-year AI Pro student membership with interactive visualizations, study notebooks, live tutoring, and 2 TB cloud storage.')">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    @php($isDark = ($theme ?? 'light') === 'dark')
    <body
        x-data="{ mobileMenu: false, region: 'US · English' }"
        class="min-h-screen flex flex-col antialiased {{ $isDark ? 'bg-black text-gray-100' : 'bg-white text-ink' }}"
    >
        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-brand-600 focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white">
            Skip to main content
        </a>

        <header class="sticky top-0 z-40 border-b backdrop-blur-md {{ $isDark ? 'bg-black/85 border-white/10' : 'bg-white/90 border-slate-200/80' }}">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-semibold tracking-tight text-lg">
                        <x-brand-mark size="w-7 h-7" :dark="$isDark" />
                        <span>AI Pro</span>
                    </a>

                    <nav aria-label="Primary navigation" class="hidden md:flex items-center gap-1 text-sm font-medium">
                        <a href="{{ route('home') }}#visualize" class="rounded-full px-3.5 py-2 transition {{ $isDark ? 'text-gray-300 hover:bg-white/10 hover:text-white' : 'text-ink-muted hover:bg-slate-100 hover:text-ink' }}">
                            Features
                        </a>
                        <a href="{{ route('home') }}#study-tools" class="rounded-full px-3.5 py-2 transition {{ $isDark ? 'text-gray-300 hover:bg-white/10 hover:text-white' : 'text-ink-muted hover:bg-slate-100 hover:text-ink' }}">
                            Study Tools
                        </a>
                        <a href="{{ route('plans.index') }}" class="rounded-full px-3.5 py-2 transition {{ request()->routeIs('plans.index') ? ($isDark ? 'bg-white/10 text-white' : 'bg-brand-50 text-brand-700') : ($isDark ? 'text-gray-300 hover:bg-white/10 hover:text-white' : 'text-ink-muted hover:bg-slate-100 hover:text-ink') }}">
                            Plans & Pricing
                        </a>
                        <a href="{{ route('home') }}#faq" class="rounded-full px-3.5 py-2 transition {{ $isDark ? 'text-gray-300 hover:bg-white/10 hover:text-white' : 'text-ink-muted hover:bg-slate-100 hover:text-ink' }}">
                            FAQ
                        </a>
                    </nav>
                </div>

                <div class="hidden md:flex items-center gap-3">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.verifications.index') }}" class="rounded-full px-4 py-2 text-sm font-medium transition {{ $isDark ? 'text-gray-200 hover:bg-white/10' : 'text-ink-muted hover:bg-slate-100' }}">
                                Reviewer Console
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-full px-4 py-2 text-sm font-medium transition {{ $isDark ? 'text-gray-300 hover:bg-white/10' : 'text-ink-muted hover:bg-slate-100' }}">
                                Sign out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-medium transition {{ $isDark ? 'text-gray-300 hover:bg-white/10 hover:text-white' : 'text-ink-muted hover:bg-slate-100 hover:text-ink' }}">
                            Reviewer Login
                        </a>
                    @endauth
                    <a href="{{ route('verify.create', ['plan' => 'pro']) }}" class="inline-flex items-center gap-1.5 rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                        Claim free plan
                    </a>
                </div>

                <button
                    type="button"
                    @click="mobileMenu = true"
                    aria-label="Open menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full md:hidden {{ $isDark ? 'text-gray-200 hover:bg-white/10' : 'text-ink hover:bg-slate-100' }}"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </header>

        {{-- Mobile Full-Screen Navigation Sheet --}}
        <div
            x-cloak
            x-show="mobileMenu"
            x-transition.opacity
            @keydown.escape.window="mobileMenu = false"
            class="fixed inset-0 z-50 flex flex-col md:hidden {{ $isDark ? 'bg-obsidian-950 text-white' : 'bg-white text-ink' }}"
            role="dialog"
            aria-modal="true"
            aria-label="Mobile menu"
        >
            <div class="flex h-16 items-center justify-between border-b px-4 {{ $isDark ? 'border-white/10' : 'border-slate-200' }}">
                <a href="{{ route('home') }}" @click="mobileMenu = false" class="flex items-center gap-2 font-semibold text-lg">
                    <x-brand-mark size="w-7 h-7" :dark="$isDark" />
                    <span>AI Pro</span>
                </a>
                <button
                    type="button"
                    @click="mobileMenu = false"
                    aria-label="Close menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full {{ $isDark ? 'hover:bg-white/10' : 'hover:bg-slate-100' }}"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <nav class="flex-1 overflow-y-auto px-6 py-6 space-y-2 text-lg font-medium">
                <a href="{{ route('home') }}" @click="mobileMenu = false" class="block rounded-2xl px-4 py-3.5 {{ $isDark ? 'hover:bg-white/10' : 'hover:bg-slate-100' }}">Student Offer</a>
                <a href="{{ route('home') }}#visualize" @click="mobileMenu = false" class="block rounded-2xl px-4 py-3.5 {{ $isDark ? 'hover:bg-white/10' : 'hover:bg-slate-100' }}">Visualizations</a>
                <a href="{{ route('home') }}#study-tools" @click="mobileMenu = false" class="block rounded-2xl px-4 py-3.5 {{ $isDark ? 'hover:bg-white/10' : 'hover:bg-slate-100' }}">Study Tools</a>
                <a href="{{ route('plans.index') }}" @click="mobileMenu = false" class="block rounded-2xl px-4 py-3.5 {{ $isDark ? 'hover:bg-white/10' : 'hover:bg-slate-100' }}">Plans & Pricing</a>
                <a href="{{ route('home') }}#faq" @click="mobileMenu = false" class="block rounded-2xl px-4 py-3.5 {{ $isDark ? 'hover:bg-white/10' : 'hover:bg-slate-100' }}">FAQ</a>
                <a href="{{ route('login') }}" @click="mobileMenu = false" class="block rounded-2xl px-4 py-3.5 {{ $isDark ? 'hover:bg-white/10' : 'hover:bg-slate-100' }}">Reviewer Login</a>
            </nav>
            <div class="border-t p-4 {{ $isDark ? 'border-white/10' : 'border-slate-200' }}">
                <a href="{{ route('verify.create', ['plan' => 'pro']) }}" class="flex w-full items-center justify-center rounded-full bg-brand-600 px-6 py-3.5 text-base font-semibold text-white">
                    Claim free student plan
                </a>
            </div>
        </div>

        <main id="main" class="flex-1">
            @yield('content')
        </main>

        <footer class="border-t {{ $isDark ? 'bg-black border-white/10 text-gray-400' : 'bg-white border-slate-200 text-ink-muted' }}">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 gap-8 md:grid-cols-4 lg:gap-12">
                    <div class="col-span-2 md:col-span-1 space-y-4">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-semibold text-lg {{ $isDark ? 'text-white' : 'text-ink' }}">
                            <x-brand-mark size="w-7 h-7" :dark="$isDark" />
                            <span>AI Pro</span>
                        </a>
                        <p class="text-sm leading-relaxed">
                            Original clean-room student AI platform concept with Supabase Postgres, S3 storage, and serverless Vercel hosting.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider {{ $isDark ? 'text-gray-200' : 'text-ink' }}">Capabilities</h3>
                        <ul class="mt-4 space-y-2.5 text-sm">
                            <li><a href="{{ route('home') }}#visualize" class="hover:text-brand-600 transition">Interactive Visuals</a></li>
                            <li><a href="{{ route('home') }}#study-tools" class="hover:text-brand-600 transition">Study Notebooks</a></li>
                            <li><a href="{{ route('home') }}#more-power" class="hover:text-brand-600 transition">Live Voice Sessions</a></li>
                            <li><a href="{{ route('home') }}#prompts" class="hover:text-brand-600 transition">Prompt Templates</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider {{ $isDark ? 'text-gray-200' : 'text-ink' }}">Plans & Access</h3>
                        <ul class="mt-4 space-y-2.5 text-sm">
                            <li><a href="{{ route('plans.index') }}" class="hover:text-brand-600 transition">Compare Plans</a></li>
                            <li><a href="{{ route('verify.create', ['plan' => 'pro']) }}" class="hover:text-brand-600 transition">Verify Student Status</a></li>
                            <li><a href="{{ route('home') }}#faq" class="hover:text-brand-600 transition">Student FAQ</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-brand-600 transition">Reviewer Console</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider {{ $isDark ? 'text-gray-200' : 'text-ink' }}">Region & Language</h3>
                        <div class="mt-4">
                            <label for="footer-region" class="sr-only">Region and language</label>
                            <select
                                id="footer-region"
                                x-model="region"
                                class="w-full rounded-xl border px-3 py-2 text-sm focus:border-brand-600 focus:outline-none {{ $isDark ? 'bg-obsidian-850 border-white/15 text-gray-200' : 'bg-slate-50 border-slate-200 text-ink' }}"
                            >
                                <option>US · English</option>
                                <option>BD · English</option>
                                <option>UK · English</option>
                                <option>CA · English</option>
                                <option>AU · English</option>
                            </select>
                        </div>
                        <p class="mt-3 text-xs">Active locale: <span x-text="region" class="font-medium"></span></p>
                    </div>
                </div>

                <div class="mt-10 flex flex-col gap-4 border-t pt-6 text-xs sm:flex-row sm:items-center sm:justify-between {{ $isDark ? 'border-white/10' : 'border-slate-200' }}">
                    <p>&copy; {{ date('Y') }} AI Pro. Independent clean-room demo implementation — no affiliation with third-party AI vendors.</p>
                    <div class="flex flex-wrap items-center gap-5">
                        <a href="{{ route('privacy') }}" class="hover:text-brand-600 transition">Privacy Policy</a>
                        <a href="{{ route('terms') }}" class="hover:text-brand-600 transition">Terms of Service</a>
                        <a href="{{ route('api.plans') }}" class="hover:text-brand-600 transition">Plans API</a>
                    </div>
                </div>
            </div>
        </footer>

        @stack('mobile-bar')
    </body>
</html>
