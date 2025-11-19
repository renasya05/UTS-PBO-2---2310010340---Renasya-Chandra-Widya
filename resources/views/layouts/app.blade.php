<!DOCTYPE html>
<html>
<head>
    <title>Restoran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar .nav-link:hover {
            color: #ffe5f2 !important;
            text-decoration: underline;
        }

        .navbar .active {
            text-decoration: underline;
            font-weight: 700 !important;
        }

        body {
            background-color: #ffd6e8 !important;
        }
        body {
        background-color: #ffd6e8 !important;
        }
        .text-pink {
            color: #ff4f9a !important;
        }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm" style="background-color: #ff7eb9;">
    <div class="container">

        {{-- BRAND / TITLE --}}
        <a class="navbar-brand fw-bold text-white" href="{{ url('/') }}">
            🍽️ Restoran
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold {{ request()->is('dashboard') ? 'active' : '' }}"
                       href="{{ url('/dashboard') }}">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold {{ request()->is('menus*') ? 'active' : '' }}"
                       href="{{ route('menus.index') }}">
                        Menu
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold {{ request()->is('categories*') ? 'active' : '' }}"
                       href="{{ route('categories.index') }}">
                        Kategori
                    </a>
                </li>
            </ul>
        </div>

    </div>
</nav>

@yield('content')

</body>
</html>