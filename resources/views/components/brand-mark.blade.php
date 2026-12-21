@props(['size' => 'w-6 h-6', 'dark' => false])

<svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <linearGradient id="aipro-grad-{{ $dark ? 'd' : 'l' }}" x1="4" y1="4" x2="28" y2="28" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="{{ $dark ? '#8AB4F8' : '#1A73E8' }}"/>
            <stop offset="55%" stop-color="#3B82F6"/>
            <stop offset="100%" stop-color="#7C3AED"/>
        </linearGradient>
    </defs>
    <rect x="3" y="3" width="26" height="26" rx="8" fill="url(#aipro-grad-{{ $dark ? 'd' : 'l' }})"/>
    <path d="M16 7.5L18.6 13.4L24.5 16L18.6 18.6L16 24.5L13.4 18.6L7.5 16L13.4 13.4L16 7.5Z" fill="#FFFFFF"/>
</svg>
