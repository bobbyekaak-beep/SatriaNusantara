<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Satria Nusantara</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Nunito:wght@600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/game.css') }}" rel="stylesheet">
    <link href="{{ asset('css/tambahan.css') }}" rel="stylesheet">
</head>
<body class="@yield('body-class', 'latar-game')">
    @include('komponen.notifikasi')
    <main class="@yield('main-class', 'container py-4')">
        @yield('content')
    </main>
</body>
</html>
