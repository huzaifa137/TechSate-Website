<!doctype html>
<html lang="en" class="nojs">
<head>
<meta charset="utf-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="viewport" content="width=device-width,initial-scale=1">
@yield('meta')
<link rel="icon" type="image/png" href="{{ url('assets/img/favicon.png') }}">
<link rel="apple-touch-icon" href="{{ url('assets/img/favicon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap"
        rel="stylesheet">
<script>(function () { try { var d = document.documentElement, t = localStorage.getItem("ts-theme"); if (t) d.setAttribute("data-theme", t); var l = localStorage.getItem("ts-lang"); if (l === "ar") { d.lang = "ar"; d.dir = "rtl" } } catch (e) { } })()</script>
<link rel="stylesheet" href="{{ url('assets/css/styles.css') }}">
@yield('styles')
</head>
<body data-email="hello@techsate.com">
@yield('top')
@include('partials.header')
@yield('content')
@include('partials.footer')
@yield('lead')
<script src="{{ url('assets/js/i18n.js') }}" defer></script>
<script src="{{ url('assets/js/main.js') }}" defer></script>
@yield('scripts')
</body>
</html>
