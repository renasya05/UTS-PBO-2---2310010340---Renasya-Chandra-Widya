<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Restoran Acy</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-pink-50">

    {{-- NAVBAR --}}
    @include('layouts.navbar')

    {{-- CONTENT --}}
    <main class="max-w-7xl mx-auto py-8 px-6">
        @yield('content')
    </main>

</body>
</html>
