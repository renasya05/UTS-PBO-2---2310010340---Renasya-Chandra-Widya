<x-guest-layout>
    <!-- LOGO & TITLE -->
    <div class="text-center mb-6">
        <div class="text-4xl mb-2">🍽️</div>
        <h1 class="text-2xl font-extrabold text-pink-600">
            Restoran Acy
        </h1>
        <p class="text-sm text-gray-500">
            Silakan login untuk melanjutkan
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email" class="text-pink-600 font-semibold"/>
            <x-text-input
                id="email"
                class="block mt-1 w-full rounded-lg border-pink-300 focus:border-pink-500 focus:ring-pink-500"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Password" class="text-pink-600 font-semibold"/>
            <x-text-input
                id="password"
                class="block mt-1 w-full rounded-lg border-pink-300 focus:border-pink-500 focus:ring-pink-500"
                type="password"
                name="password"
                required
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember -->
        <div class="flex items-center">
            <input
                id="remember_me"
                type="checkbox"
                class="rounded border-pink-300 text-pink-600 focus:ring-pink-500"
                name="remember"
            >
            <label for="remember_me" class="ml-2 text-sm text-gray-600">
                Remember me
            </label>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between">
            @if (Route::has('password.request'))
                <a class="text-sm text-pink-600 hover:underline"
                   href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif

            <button
                type="submit"
                class="bg-gradient-to-r from-pink-500 to-rose-500
                       hover:from-pink-600 hover:to-rose-600
                       text-white font-semibold px-6 py-2 rounded-lg shadow transition">
                Log in
            </button>
        </div>
    </form>
</x-guest-layout>