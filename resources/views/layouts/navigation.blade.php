<nav x-data="{ open: false }" class="bg-pink-50 border-b border-pink-200">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-14">
            <div class="flex flex-1">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="focus:outline-none">
                        <img src="{{ asset('images/mymelody.png') }}" alt="My Melody" class="block h-9 w-auto">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ml-10 sm:flex flex-1">

                    @if(auth()->user()->role === 'admin')
                    <x-nav-link :href="route('admin.dashboard')"
                        :active="request()->routeIs('admin.dashboard')"
                        class="text-pink-600 hover:text-pink-800 focus:outline-none">
                        Dashboard Admin
                    </x-nav-link>

                    @else
                    <x-nav-link :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')"
                        class="text-pink-600 hover:text-pink-800 focus:outline-none">
                        Beranda
                    </x-nav-link>

                    {{-- Dropdown Tugas --}}
                    <div class="flex items-center h-full">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center h-10 px-3 py-2 text-sm font-medium text-pink-600 rounded-md hover:text-pink-800 focus:outline-none">
                                    Tugas
                                    <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('tugas.index')" class="text-pink-600 hover:text-pink-800 focus:outline-none">
                                    Semua Tugas
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('tugas.index', ['status' => 'pending'])" class="text-pink-600 hover:text-pink-800 focus:outline-none">
                                    Pending
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('tugas.index', ['status' => 'selesai'])" class="text-pink-600 hover:text-pink-800 focus:outline-none">
                                    Selesai
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <x-nav-link :href="route('jadwal.index')"
                        :active="request()->routeIs('jadwal.*')"
                        class="text-pink-600 hover:text-pink-800 focus:outline-none">
                        Jadwal
                    </x-nav-link>

                    <x-nav-link :href="route('ruang.index')"
                        :active="request()->routeIs('ruang.*')"
                        class="text-pink-600 hover:text-pink-800 focus:outline-none">
                        Ruang
                    </x-nav-link>

                    @endif

                </div>

                <!-- Settings Dropdown -->
                <div class="hidden sm:flex sm:items-center sm:ml-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-pink-600 rounded-md hover:text-pink-800 focus:outline-none">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ml-1">
                                    <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')" class="text-pink-600 hover:text-pink-800 focus:outline-none">
                                Profile
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-pink-600 hover:text-pink-800 focus:outline-none">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Hamburger -->
                <div class="-mr-2 flex items-center sm:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-pink-500 hover:text-pink-700 focus:outline-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Responsive Navigation Menu -->
        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
            <div class="pt-2 pb-3 space-y-1">

                @if(auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-pink-600">
                    Dashboard Admin
                </x-responsive-nav-link>

                @else
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-pink-600">
                    Home
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('tugas.index')" :active="request()->routeIs('tugas.*')" class="text-pink-600">
                    Tugas
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('jadwal.index')" :active="request()->routeIs('jadwal.*')" class="text-pink-600">
                    Jadwal
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('ruang.index')" :active="request()->routeIs('ruang.*')" class="text-pink-600">
                    Ruang
                </x-responsive-nav-link>
                @endif

            </div>

            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-pink-200">
                <div class="px-4">
                    <div class="font-medium text-base text-pink-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-pink-600">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" class="text-pink-600 hover:text-pink-800 focus:outline-none">
                        Profile
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-pink-600 hover:text-pink-800 focus:outline-none">
                            Log Out
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        </div>
</nav>