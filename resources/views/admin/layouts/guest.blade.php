<!doctype html>
<html lang="en" class="nojs">
<head>
@include('admin.partials.head')
</head>
<body data-page="{{ $page }}" data-title="{{ $title }}">
@yield('content')
@include('admin.partials.scripts')
@yield('scripts')
</body>
</html>
