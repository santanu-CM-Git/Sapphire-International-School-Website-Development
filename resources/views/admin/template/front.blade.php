<!DOCTYPE html>
<html>
<head>
    <title>{{ $page->title ?? 'Website Page1' }}</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">
</head>
<body>
    @yield('content')
</body>
</html>
