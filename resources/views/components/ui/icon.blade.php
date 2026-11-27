@props(['name'])

<svg {{ $attributes->class(['shrink-0', 'size-5' => ! $attributes->has('class')]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor"
    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('archive') <path d="M3 4h18v5H3zM5 9v11h14V9M10 13h4"/> @break
        @case('arrow-left') <path d="m10 6-6 6 6 6M4 12h16"/> @break
        @case('arrow-right') <path d="m14 6 6 6-6 6M4 12h16"/> @break
        @case('building') <path d="M3 21h18M6 21V3h12v18M10 21v-4h4v4M9 7h1m4 0h1M9 11h1m4 0h1"/> @break
        @case('calendar') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-13 5h2m4 0h2"/> @break
        @case('check') <path d="m5 12 4 4L19 6"/> @break
        @case('chevron') <path d="m6 9 6 6 6-6"/> @break
        @case('clock') <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/> @break
        @case('close') <path d="m6 6 12 12M18 6 6 18"/> @break
        @case('dashboard') <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/> @break
        @case('download') <path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/> @break
        @case('edit') <path d="m15 5 4 4M4 20l4.2-1 12-12-3.2-3.2-12 12L4 20Z"/> @break
        @case('eye') <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="2.5"/> @break
        @case('eye-off') <path d="m3 3 18 18M10.6 6.1A12.9 12.9 0 0 1 12 6c6.5 0 10 6 10 6a14.5 14.5 0 0 1-2.3 2.7M6.4 7.3A14.5 14.5 0 0 0 2 12s3.5 6 10 6a10.4 10.4 0 0 0 4.3-.9"/> @break
        @case('file') <path d="M5 3h9l5 5v13H5zM14 3v6h5M8 13h8m-8 4h6"/> @break
        @case('folder') <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/> @break
        @case('info') <circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/> @break
        @case('lock') <rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2"/> @break
        @case('logout') <path d="M11 4H5v16h6m-1-8h10m-4-4 4 4-4 4"/> @break
        @case('mail') <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/> @break
        @case('menu') <path d="M4 6h16M4 12h16M4 18h16"/> @break
        @case('person') <circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v2"/> @break
        @case('plus') <path d="M12 5v14M5 12h14"/> @break
        @case('print') <path d="M7 8V3h10v5M7 17H4V8h16v9h-3M7 14h10v7H7zm9-3h1"/> @break
        @case('search') <circle cx="10.5" cy="10.5" r="5.5"/><path d="m15 15 4.5 4.5"/> @break
        @case('settings') <path d="M4 6h16M4 12h16M4 18h16M8 4v4m8 2v4m-6 2v4"/> @break
        @case('share') <circle cx="5" cy="12" r="2.5"/><circle cx="18" cy="5" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="m7.2 10.8 8.6-4.6M7.2 13.2l8.6 4.6"/> @break
        @case('tag') <path d="M3 4h8l10 10-7 7L4 11V4Z"/><circle cx="8" cy="8" r="1"/> @break
        @case('trash') <path d="M4 6h16M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7"/> @break
        @case('users') <circle cx="9" cy="8" r="3"/><path d="M3 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2m2-14a3 3 0 0 1 0 6m1 3a4 4 0 0 1 3 4v1"/> @break
    @endswitch
</svg>
