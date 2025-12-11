<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Default Title')</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.0/dist/sweetalert2.min.css" rel="stylesheet">
<meta name="description" content="@yield('description', 'Default Title')">
<meta property="og:title" content="@yield('og:title', 'Default OG Title')">
<meta property="og:description" content="@yield('og:description', 'Default OG Description')">
<meta property="og:image" content="@yield('og:image', secure_asset('storage/coming-soon.jpg'))">
<meta property="og:url" content="@yield('og:url', url()->current())">
<meta property="og:type" content="@yield('og:type', 'website')">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('twitter:title', 'Default Twitter Title')">
<meta name="twitter:description" content="@yield('twitter:description', 'Default Twitter Description')">
<meta name="twitter:image" content="@yield('twitter:image', secure_asset('storage/coming-soon.jpg'))">
<link rel="apple-touch-icon" sizes="180x180" href="/fav.jpg">
<link rel="icon" type="image/png" sizes="32x32" href="/fav.jpg">
<link rel="icon" type="image/png" sizes="16x16" href="/fav.jpg">
<link rel="manifest" href="/site.webmanifest">

