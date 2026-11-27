@props(['name', 'class' => 'h-5 w-5'])

<svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
    @switch($name)
        @case('document')
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-8.5a2.25 2.25 0 0 0-2.25-2.25h-7.5L4.5 8.75v11A1.75 1.75 0 0 0 6.25 21.5h11a2.25 2.25 0 0 0 2.25-2.25v-5ZM9.75 3.75v5h-5m4.5 5h6m-6 3.5h6" />
            @break
        @case('handshake')
            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 12.75 2.25 2.25a2.12 2.12 0 0 0 3 0l4.25-4.25M3.75 10.5l4.5-4.5 3 1.5 2.25-1.5 6.75 4.5-3 3m-13.5-3-2.25 2.25 4.5 4.5 2.25-2.25m8.25-4.5 3 3-4.5 4.5-2.25-2.25" />
            @break
        @case('light-bulb')
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 18h6m-5.25 3h4.5M8.25 14.25a6 6 0 1 1 7.5 0c-.85.66-1.25 1.32-1.25 2.25h-5c0-.93-.4-1.59-1.25-2.25Z" />
            @break
        @case('target')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m0 13.5V21m9-9h-2.25M5.25 12H3m15.364-6.364-1.59 1.59M7.226 16.774l-1.59 1.59m12.728 0-1.59-1.59M7.226 7.226l-1.59-1.59M16.5 12a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
            @break
        @case('rocket')
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.13v-3.75a3 3 0 0 0-3-3H3a6 6 0 0 1 7.13-5.84m5.46 5.46 3.28-3.28a7.5 7.5 0 0 0 1.79-7.71 7.5 7.5 0 0 0-7.71 1.79l-3.28 3.28m5.92 5.92-5.92-5.92m5.92 5.92-1.42 4.95-4.5-4.5m-3.3 1.1a2.25 2.25 0 1 1-3.18-3.18 2.25 2.25 0 0 1 3.18 3.18Z" />
            @break
        @case('heart')
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0 4.1-6.6 8.25-9 10.5-2.4-2.25-9-6.4-9-10.5a4.5 4.5 0 0 1 8.25-2.5A4.5 4.5 0 0 1 21 8.25Z" />
            @break
        @case('sparkles')
            <path stroke-linecap="round" stroke-linejoin="round" d="m9.813 5.146 1.107-2.31 1.107 2.31 2.31 1.107-2.31 1.107-1.107 2.31-1.107-2.31-2.31-1.107 2.31-1.107ZM19 13l.75 1.5 1.5.75-1.5.75L19 17.5l-.75-1.5-1.5-.75 1.5-.75L19 13ZM5 13l1.25 2.5 2.5 1.25-2.5 1.25L5 20.5l-1.25-2.5-2.5-1.25 2.5-1.25L5 13Z" />
            @break
        @case('bolt')
            <path stroke-linecap="round" stroke-linejoin="round" d="m13.5 2.25-9 11.25h6l-.75 8.25 9-11.25h-6l.75-8.25Z" />
            @break
        @case('users')
            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.75a3 3 0 0 0-3-3H9a3 3 0 0 0-3 3v1.5h12v-1.5ZM12 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm6.75 2.25a2.25 2.25 0 1 0-1.5-3.91m-12 3.91a2.25 2.25 0 1 1 1.5-3.91" />
            @break
        @case('bell')
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 18.75a2.25 2.25 0 0 1-4.5 0m9-1.5H5.25l1.5-2.25v-4.5a5.25 5.25 0 1 1 10.5 0V15l1.5 2.25Z" />
            @break
        @case('chart')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v17.25H21M7.5 15l4.5-4.5 3 3 5.25-6" />
            @break
        @case('academic-cap')
            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 9 9.75-5.25L21.75 9 12 14.25 2.25 9Zm3.75 2.25v5.25c3.75 3 8.25 3 12 0v-5.25M21.75 9v6" />
            @break
        @case('briefcase')
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75V5.25A2.25 2.25 0 0 1 10.5 3h3a2.25 2.25 0 0 1 2.25 2.25v1.5m-13.5 0h18v12a2.25 2.25 0 0 1-2.25 2.25H4.5A2.25 2.25 0 0 1 2.25 18.75v-12Zm0 5.25a27.75 27.75 0 0 0 19.5 0" />
            @break
        @case('check')
            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12.75 4.5 4.5L19 7.5" />
            @break
        @case('arrow-right')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m-6.75-6.75L19.5 12l-6.75 6.75" />
            @break
    @endswitch
</svg>
