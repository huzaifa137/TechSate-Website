<!doctype html>
<html lang="en" class="nojs">
<head>
@include('admin.partials.head')
</head>
<body data-page="{{ $page }}" data-title="{{ $title }}">
<div class="app" id="app">
@include('admin.partials.sidebar')
<div class="main">
@include('admin.partials.topbar')
<main class="content" id="main" tabindex="-1">
@yield('content')
</main>
</div>
<div class="scrim" id="scrim"></div>
</div>
@include('admin.partials.scripts')
@yield('scripts')
</body>
</html>
