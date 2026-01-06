<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Cafe Emirates')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="text-[#212121] bg-white">
@include('partials.navbar')
<main class="pt-16 min-h-screen">@yield('content')</main>
@include('partials.footer')
</body>
</html>
