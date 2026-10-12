@props(['mark' => true])

<svg {{ $attributes->merge(['viewBox' => '0 0 40 40', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
    <defs>
        <linearGradient id="brandMarkGradient" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
            <stop stop-color="#6366f1" />
            <stop offset="1" stop-color="#4338ca" />
        </linearGradient>
    </defs>
    <rect width="40" height="40" rx="11" fill="url(#brandMarkGradient)" />
    <path d="M13 15.5h14l-1.1 10.2a2 2 0 0 1-2 1.8h-7.8a2 2 0 0 1-2-1.8L13 15.5Z" fill="#fff" fill-opacity="0.16" />
    <path d="M16 16v-1.5a4 4 0 0 1 8 0V16" stroke="#fff" stroke-width="2" stroke-linecap="round" />
    <path d="M15.6 16.2h8.8l-.8 8.4a1.4 1.4 0 0 1-1.4 1.3h-4.4a1.4 1.4 0 0 1-1.4-1.3l-.8-8.4Z" fill="#fff" />
    <path d="M19.9 18.4l-1.8 3.1h1.6l-.6 2.6 2.4-3.4h-1.7l.1-2.3Z" fill="#4f46e5" />
</svg>
