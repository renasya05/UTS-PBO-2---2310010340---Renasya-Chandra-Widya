<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Restoran Acy') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center
             bg-gradient-to-br from-pink-200 via-rose-200 to-pink-300">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">
        {{ $slot }}
    </div>

</body>
</html>