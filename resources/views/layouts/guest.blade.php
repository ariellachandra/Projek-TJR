<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-pink-800 antialiased bg-gradient-to-b from-pink-200 to-pink-400">

    <div class="flex flex-col justify-center items-center min-h-screen px-4 bg-gradient-to-b from-pink-200 to-pink-400 font-sans text-pink-800 antialiased">
        <div>
            {{ $slot }}
        </div>
    </div>
</body>
</html>
