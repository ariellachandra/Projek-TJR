<x-guest-layout>
    <!-- Kotak Form -->
    <div class="w-full max-w-md bg-pink-50 rounded-xl p-6 shadow-md shadow-pink-200 mx-auto">

        <form method="POST" action="{{ route('register') }}" class="w-full space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Name')" class="text-pink-700" />
                <x-text-input id="name" class="block mt-1 w-full border-pink-300 focus:border-pink-500 focus:ring focus:ring-pink-200" type="text" name="name"
                    :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-pink-600" />
            </div>

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-pink-700" />
                <x-text-input id="email" class="block mt-1 w-full border-pink-300 focus:border-pink-500 focus:ring focus:ring-pink-200" type="email" name="email"
                    :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-pink-600" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-pink-700" />
                <x-text-input id="password" class="block mt-1 w-full border-pink-300 focus:border-pink-500 focus:ring focus:ring-pink-200"
                    type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-pink-600" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-pink-700" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full border-pink-300 focus:border-pink-500 focus:ring focus:ring-pink-200"
                    type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-pink-600" />
            </div>

            <!-- Tombol dan Link Login -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mt-4">
                <a class="underline text-sm text-pink-600 hover:text-pink-800 mt-2 sm:mt-0" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <x-primary-button class="w-full sm:w-auto bg-pink-500 hover:bg-pink-600 border-pink-500">
                    {{ __('Register') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
