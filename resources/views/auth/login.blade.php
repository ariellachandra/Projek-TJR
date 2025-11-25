<x-guest-layout>
    <!-- Kotak Form -->
    <div class="w-full max-w-md bg-pink-50 rounded-xl p-6 shadow-md shadow-pink-200 mx-auto">

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="w-full space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-pink-700" />
                <x-text-input id="email" class="block mt-1 w-full border-pink-300 focus:border-pink-500 focus:ring focus:ring-pink-200" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-pink-600" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-pink-700" />
                <x-text-input id="password" class="block mt-1 w-full border-pink-300 focus:border-pink-500 focus:ring focus:ring-pink-200"
                              type="password"
                              name="password"
                              required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-pink-600" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-pink-300 text-pink-600 shadow-sm focus:ring-pink-500" name="remember">
                <label for="remember_me" class="ml-2 text-sm text-pink-700">{{ __('Remember me') }}</label>
            </div>

            <!-- Tombol dan Forgot Password -->
            <div class="flex items-center justify-end mt-4 gap-4 flex-col sm:flex-row w-full">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-pink-600 hover:text-pink-800 mt-2 sm:mt-0" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-primary-button class="w-full sm:w-auto bg-pink-500 hover:bg-pink-600 border-pink-500">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>

        </form>
    </div>
</x-guest-layout>
