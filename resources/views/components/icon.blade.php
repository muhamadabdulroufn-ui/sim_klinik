@props(['name' => 'heart-pulse', 'class' => ''])

<svg {{ $attributes->merge(['class' => 'size-5 shrink-0', 'viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round', 'aria-hidden' => 'true']) }}>
    @switch($name)
        @case('menu') <path d="M4 6h16M4 12h16M4 18h16" /> @break
        @case('x') <path d="m18 6-12 12M6 6l12 12" /> @break
        @case('sun') <circle cx="12" cy="12" r="4" /><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" /> @break
        @case('moon') <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z" /> @break
        @case('home') <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z" /> @break
        @case('info') <circle cx="12" cy="12" r="10" /><path d="M12 16v-4m0-4h.01" /> @break
        @case('heart-pulse') <path d="M20.8 8.6c0 5.4-8.8 11.4-8.8 11.4S3.2 14 3.2 8.6A4.6 4.6 0 0 1 12 6.3a4.6 4.6 0 0 1 8.8 2.3Z" /><path d="M3 12h4l2-3 3 6 2-3h7" /> @break
        @case('building') <rect x="4" y="3" width="16" height="18" rx="2" /><path d="M9 21v-4h6v4M8 7h1m6 0h1M8 11h1m6 0h1" /> @break
        @case('calculator') <rect x="5" y="2" width="14" height="20" rx="2" /><path d="M8 6h8v4H8zm0 8h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01" /> @break
        @case('clock-3') <circle cx="12" cy="12" r="10" /><path d="M12 6v6l4 2" /> @break
        @case('user') <circle cx="12" cy="8" r="4" /><path d="M5 21a7 7 0 0 1 14 0" /> @break
        @case('users') <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75" /><circle cx="10" cy="7" r="4" /> @break
        @case('stethoscope') <path d="M6 3v5a4 4 0 0 0 8 0V3m-8 0H4m2 0h2m6 0h-2m2 0h2m-6 9v2a4 4 0 0 0 8 0v-1" /><circle cx="18" cy="11" r="2" /> @break
        @case('baby') <circle cx="12" cy="12" r="9" /><path d="M9 10h.01M15 10h.01M9 15s1 2 3 2 3-2 3-2m-3-8V5" /> @break
        @case('syringe') <path d="m18 2 4 4M17 7l3-3M2 22l9-9m-5 5 3 3m1-10 5 5m-1-9 4 4-7 7-4-4z" /> @break
        @case('flask') <path d="M9 3h6m-5 0v7l-5.5 8.4A2 2 0 0 0 6.2 21h11.6a2 2 0 0 0 1.7-2.6L14 10V3m-5 12h6" /> @break
        @case('activity') <path d="M22 12h-4l-3 9L9 3l-3 9H2" /> @break
        @case('shield-plus') <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" /><path d="M12 8v8m-4-4h8" /> @break
        @case('clipboard-heart') <rect x="5" y="4" width="14" height="18" rx="2" /><path d="M9 4.5a3 3 0 0 1 6 0V6H9zm-1 9h2l1-2 2 4 1-2h2" /> @break
        @case('scan-heart') <path d="M3 7V5a2 2 0 0 1 2-2h2m12 0h2v4M3 17v2a2 2 0 0 0 2 2h2m12 0h2v-4M3 12h3l2-3 3 6 2-3h5" /> @break
        @case('arrow-right') <path d="M5 12h14m-7-7 7 7-7 7" /> @break
        @case('arrow-up-right') <path d="M7 17 17 7M7 7h10v10" /> @break
        @case('check') <path d="m5 12 4 4L19 6" /> @break
        @case('circle-check') <circle cx="12" cy="12" r="10" /><path d="m8 12 2.5 2.5L16 9" /> @break
        @case('plus') <path d="M12 5v14m-7-7h14" /> @break
        @case('trash') <path d="M3 6h18m-2 0-.9 14H5.9L5 6m3 0V4h8v2m-5 4v6m3-6v6" /> @break
        @case('search') <circle cx="11" cy="11" r="7" /><path d="m20 20-4-4" /> @break
        @case('message-circle') <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z" /> @break
        @case('phone') <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.4 2.8a2 2 0 0 1-.6 1.7L7 10a16 16 0 0 0 7 7l1.8-1.9a2 2 0 0 1 1.7-.6l2.8.4a2 2 0 0 1 1.7 2Z" /> @break
        @case('calendar') <rect x="3" y="4" width="18" height="17" rx="2" /><path d="M16 2v4M8 2v4M3 10h18" /> @break
        @case('log-out') <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4m7 14 5-5-5-5m5 5H9" /> @break
        @case('list-ordered') <path d="M10 6h11m-11 6h11m-11 6h11M4 6h1v4m-2 0h3m-2 4h2l-2 2h2m-3 2h3" /> @break
        @case('alert') <path d="m10.3 3.9-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-3.1l-8-14a2 2 0 0 0-3.4 0Z" /><path d="M12 9v4m0 4h.01" /> @break
        @case('image') <rect x="3" y="3" width="18" height="18" rx="2" /><circle cx="9" cy="9" r="2" /><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21" /> @break
        @case('star') <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3L5.8 21l1.2-6.9-5-4.9 6.9-1z" /> @break
        @case('megaphone') <path d="m3 11 18-5v12L3 13zm0 0v2a4 4 0 0 0 4 4h1" /> @break
        @case('settings') <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" /><circle cx="12" cy="12" r="3" /> @break
        @case('download') <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4m4-5 5 5 5-5m-5 5V3" /> @break
        @case('file-text') <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" /><path d="M14 2v6h6M16 13H8m8 4H8m2-8H8" /> @break
        @case('bar-chart') <path d="M12 20V10m6 10V4M6 20v-4" /> @break
        @default <circle cx="12" cy="12" r="9" /><path d="M12 8v4m0 4h.01" />
    @endswitch
</svg>
