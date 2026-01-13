<nav class="bg-gradient-to-r from-pink-400 to-rose-400 shadow">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between h-16 items-center">

            <!-- LOGO -->
            <div class="flex items-center gap-2 text-white font-extrabold text-lg">
                <span class="text-2xl">🍽️</span>
                <span>Restoran Acy</span>
            </div>

            <!-- MENU -->
            <div class="flex items-center gap-6">

                <a href="{{ route('dashboard') }}"
                   class="text-white font-semibold hover:text-pink-100">
                    Dashboard
                </a>

                <a href="{{ route('menus.index') }}"
                   class="text-white font-semibold hover:text-pink-100">
                    Menu
                </a>

                <a href="{{ route('menus.create') }}"
                   class="text-white font-semibold hover:text-pink-100">
                    Tambah Menu
                </a>

                <span class="text-white font-medium">
                    Hi, {{ Auth::user()->name }}
                </span>

             <form method="POST" action="{{ route('logout') }}">
            @csrf
                <x-dropdown-link href="{{ route('logout') }}"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    Log Out
                </x-dropdown-link>
        </form>

