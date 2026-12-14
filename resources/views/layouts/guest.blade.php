<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Temukan Rekan Tim Terbaikmu') | TeamMate</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col bg-page font-sans text-slate-800 antialiased">
        <x-navbar />

        <main id="main-content" class="flex-1">
            @yield('content')
        </main>

        <x-footer />
    </body>
</html>
