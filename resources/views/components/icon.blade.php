@props(['name', 'size' => 20, 'strokeWidth' => 1.8, 'class' => ''])

<svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24"
    fill="none" stroke="currentColor" stroke-width="{{ $strokeWidth }}" stroke-linecap="round" stroke-linejoin="round"
    class="km-icon {{ $class }}" aria-hidden="true">
    @switch($name)
        @case('dashboard')
            <rect x="3" y="3" width="7" height="7" rx="1" />
            <rect x="14" y="3" width="7" height="7" rx="1" />
            <rect x="14" y="14" width="7" height="7" rx="1" />
            <rect x="3" y="14" width="7" height="7" rx="1" />
        @break

        @case('users')
            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
            <circle cx="10" cy="7" r="4" />
            <path d="M20 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        @break

        @case('user')
            <circle cx="12" cy="8" r="4" />
            <path d="M4 21a8 8 0 0 1 16 0" />
        @break

        @case('home')
            <path d="m3 10 9-7 9 7" />
            <path d="M5 9v12h14V9" />
            <path d="M9 21v-7h6v7" />
        @break

        @case('building-2')
            <path d="M3 21h18" />
            <path d="M5 21V7l8-4v18" />
            <path d="M19 21V11l-6-4" />
            <path d="M9 9v.01" />
            <path d="M9 12v.01" />
            <path d="M9 15v.01" />
            <path d="M9 18v.01" />
            <path d="M16 13v.01" />
            <path d="M16 16v.01" />
            <path d="M16 19v.01" />
        @break

        @case('bed-double')
            <path d="M3 7v14" />
            <path d="M21 21V9a2 2 0 0 0-2-2H7a4 4 0 0 0-4 4" />
            <path d="M3 17h18" />
            <path d="M7 13h4v4H7z" />
            <path d="M15 13h4" />
        @break

        @case('clipboard-list')
            <rect x="5" y="4" width="14" height="17" rx="2" />
            <path d="M9 4V2h6v2" />
            <path d="M9 10h6" />
            <path d="M9 14h6" />
            <path d="M9 18h4" />
        @break

        @case('bed')
            <path d="M3 21V5" />
            <path d="M3 17h18v4" />
            <path d="M21 21V9a2 2 0 0 0-2-2H7a4 4 0 0 0-4 4" />
            <path d="M7 11h4v4H7z" />
        @break

        @case('sparkles')
            <path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3z" />
            <path d="m19 14 1 2 2 1-2 1-1 2-1-2-2-1 2-1 1-2z" />
        @break

        @case('calendar')
            <rect x="3" y="4" width="18" height="17" rx="2" />
            <path d="M16 2v4M8 2v4M3 10h18" />
            <path d="m9 15 2 2 4-4" />
        @break

        @case('wallet')
            <rect x="2" y="5" width="20" height="14" rx="2" />
            <path d="M2 10h20" />
            <path d="M16 15h2" />
        @break

        @case('chart')
            <path d="M3 3v18h18" />
            <path d="m7 14 4-4 3 3 6-7" />
        @break

        @case('star')
            <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3z" />
        @break

        @case('search')
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-4-4" />
        @break

        @case('clipboard')
            <rect x="4" y="4" width="16" height="17" rx="2" />
            <path d="M9 4V2h6v2M8 10h8M8 14h8M8 18h5" />
        @break

        @case('logout')
            <path d="M10 17l5-5-5-5" />
            <path d="M15 12H3" />
            <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7" />
        @break

        @case('plus')
            <path d="M12 5v14M5 12h14" />
        @break

        @case('edit')
            <path d="m16 4 4 4L8 20H4v-4L16 4z" />
        @break

        @case('trash')
            <path d="M3 6h18M8 6V4h8v2" />
            <path d="m19 6-1 14H6L5 6" />
            <path d="M10 11v5M14 11v5" />
        @break

        @case('download')
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
            <path d="m7 10 5 5 5-5M12 15V3" />
        @break

        @case('arrow-left')
            <path d="m12 19-7-7 7-7" />
            <path d="M19 12H5" />
        @break

        @case('check')
            <path d="m5 12 4 4L19 6" />
        @break

        @case('close')
            <path d="m18 6-12 12M6 6l12 12" />
        @break
    @endswitch
</svg>
