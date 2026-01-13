<nav class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- LOGO -->
        <div class="text-xl font-bold text-pink-600">
            🍽️ Restoran Acy
        </div>

        <!-- MENU -->
        <div class="flex items-center gap-6">

            <a href="{{ route('dashboard') }}"
               class="text-gray-700 hover:text-pink-600 font-medium">
                Dashboard
            </a>

            <a href="{{ route('menus.index') }}"
               class="text-gray-700 hover:text-pink-600 font-medium">
                Menu
            </a>

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('menus.create') }}"
                       class="text-gray-700 hover:text-pink-600 font-medium">
                        Tambah Menu
                    </a>
                @endif

                <!-- LOGOUT -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="text-white bg-pink-600 px-4 py-2 rounded-lg hover:bg-pink-700">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
