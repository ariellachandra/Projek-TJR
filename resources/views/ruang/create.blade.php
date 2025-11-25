<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Tambah Ruang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 bg-white">
                    <h2 class="text-2xl font-bold mb-6">Buat Ruang Baru</h2>

                    <x-auth-session-status class="mb-4" :status="session('success')" />

                    <form action="{{ route('ruang.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Nama Ruang -->
                        <div>
                            <label for="nama_ruang" class="block text-sm font-medium text-gray-700">
                                Nama Ruang
                            </label>
                            <input type="text" name="nama_ruang" id="nama_ruang" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                        </div>

                        {{-- Lokasi --}}
                        <div>
                            <label for="lokasi" class="block text-sm font-medium text-gray-700">
                                Lokasi
                            </label>
                            <input type="text" name="lokasi" id="lokasi"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit"
                                class="inline-flex justify-center px-4 py-2 bg-indigo-600 text-white font-medium
                                rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2
                                focus:ring-offset-2 focus:ring-indigo-500">
                                Tambah Ruang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
