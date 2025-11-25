<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Update Ruang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="container mx-auto mt-5">
                        <h2 class="mb-5 text-2xl font-bold">Update Ruang</h2>

                        <x-auth-session-status class="mb-4" :status="session('success')" />

                        @if ($errors->any())
                            <div class="mb-5 text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('ruang.update', $ruang->id) }}"
                              method="POST"
                              class="p-6 bg-white rounded shadow-md">
                            @csrf
                            @method('PUT')

                            <!-- Nama Ruang -->
                            <div class="mb-4">
                                <label class="block font-medium text-gray-700">Nama Ruang:</label>
                                <input type="text" name="nama_ruang"
                                       value="{{ old('nama_ruang', $ruang->nama_ruang) }}"
                                       required
                                       class="w-full p-2 mt-2 border-gray-300 rounded-lg
                                       focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <!-- Lokasi -->
                            <div class="mb-4">
                                <label class="block font-medium text-gray-700">Lokasi:</label>
                                <input type="text" name="lokasi"
                                       value="{{ old('lokasi', $ruang->lokasi) }}"
                                       class="w-full p-2 mt-2 border-gray-300 rounded-lg
                                       focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                        class="px-4 py-2 text-white bg-indigo-500 rounded hover:bg-indigo-600
                                        focus:ring-2 focus:ring-indigo-500">
                                    Update Ruang
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
