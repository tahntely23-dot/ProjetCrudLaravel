<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="{{asset('fontawesome-free-5.15.4-web/css/all.min.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD laravel</title>
    @vite(["resources/css/app.css","resources/js/app.js"])
</head>
<body>
    @include('layout.navbar')   
    @yield('content')
    @include('layout.footer')
</body>
</html>