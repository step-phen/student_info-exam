<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Student Info')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @vite('resources/css/app.css')
</head>
<body>
    @yield('content')
</body>
</html>
