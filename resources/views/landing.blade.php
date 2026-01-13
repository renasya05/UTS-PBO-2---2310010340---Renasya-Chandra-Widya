<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran Acy</title>

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-pink-100">

    <!-- NAVBAR -->
    <nav class="flex justify-between items-center px-8 py-5">
        <div class="flex items-center gap-2 text-pink-700 font-extrabold text-xl">
            <span class="text-2xl">🍽️</span>
            <span>Restoran Acy</span>
        </div>

        <a href="{{ route('login') }}"
           class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded-full font-semibold transition">
            Login
        </a>
    </nav>

    <!-- HERO -->
    <section class="max-w-7xl mx-auto px-8 py-24 grid md:grid-cols-2 gap-12 items-center">

        <!-- TEXT -->
        <div>
            <h1 class="text-4xl md:text-5xl font-extrabold text-pink-700 leading-tight">
                Nikmati Menu Lezat  
                <span class="text-rose-500">Restoran Acy</span>
            </h1>

            <p class="mt-6 text-gray-600 text-lg">
                Makanan, minuman, dan dessert terbaik dengan cita rasa istimewa.
                Kelola menu restoranmu dengan tampilan modern & mudah.
            </p>

            <div class="mt-8 flex gap-4">
                <a href="{{ route('login') }}"
                   class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-xl font-semibold transition">
                    Masuk Sekarang
                </a>

                <a href="#menu"
                   class="border border-pink-400 text-pink-600 hover:bg-pink-50 px-6 py-3 rounded-xl font-semibold transition">
                    Lihat Menu
                </a>
            </div>
        </div>

        <!-- IMAGE -->
        <div class="flex justify-center">
            <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092"
                 class="rounded-3xl shadow-xl max-h-[420px] object-cover"
                 alt="Makanan">
        </div>

    </section>

    <!-- FEATURE -->
    <section id="menu" class="max-w-7xl mx-auto px-8 pb-20 grid md:grid-cols-3 gap-8">

        <div class="bg-white/80 backdrop-blur rounded-2xl p-6 shadow hover:shadow-lg transition">
            <div class="text-4xl mb-3">🍛</div>
            <h3 class="font-extrabold text-lg text-pink-600">Makanan</h3>
            <p class="text-sm text-gray-600 mt-2">
                Beragam menu makanan lezat pilihan.
            </p>
        </div>

        <div class="bg-white/80 backdrop-blur rounded-2xl p-6 shadow hover:shadow-lg transition">
            <div class="text-4xl mb-3">🥤</div>
            <h3 class="font-extrabold text-lg text-pink-600">Minuman</h3>
            <p class="text-sm text-gray-600 mt-2">
                Minuman segar untuk menemani santapanmu.
            </p>
        </div>

        <div class="bg-white/80 backdrop-blur rounded-2xl p-6 shadow hover:shadow-lg transition">
            <div class="text-4xl mb-3">🍰</div>
            <h3 class="font-extrabold text-lg text-pink-600">Dessert</h3>
            <p class="text-sm text-gray-600 mt-2">
                Penutup manis yang bikin nagih.
            </p>
        </div>

    </section>

</body>
</html>
