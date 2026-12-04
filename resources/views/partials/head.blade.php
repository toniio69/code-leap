<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    {{ filled($title ?? null) ? $title.' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
</title>

<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}" sizes="any">
<link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

{{-- Preconnect before first render; avoids a late TLS handshake when fonts kick in --}}
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://www.youtube.com">
<link rel="preconnect" href="https://i.ytimg.com">

{{-- Preload the latin Inter variable font so text paints immediately (fixes FCP/CLS) --}}
<link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource-variable/inter/files/inter-latin-wght-normal.woff2') }}">

<script>
    // Apply the saved theme before first paint to avoid a flash of the wrong theme.
    (function () {
        var theme = localStorage.getItem('theme');
        var dark = theme === 'dark' || (theme === null && window.matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('dark', dark);
    })();
</script>

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
