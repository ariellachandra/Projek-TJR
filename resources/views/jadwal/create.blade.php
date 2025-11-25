<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Tambah Jadwal') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 bg-white">
                    <h2 class="text-2xl font-bold mb-6">Buat Jadwal Baru</h2>

                    <x-auth-session-status class="mb-4" :status="session('success')" />

                    <!-- Tampilkan error -->
                    @if($errors->any())
                        <div class="mb-4 text-sm text-red-600">
                            <ul class="list-disc ml-5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('jadwal.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Mata Kuliah -->
                        <div>
                            <label for="mata_kuliah" class="block text-sm font-medium text-gray-700">
                                Mata Kuliah
                            </label>
                            <input type="text" name="mata_kuliah" id="mata_kuliah" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                        </div>

                        <!-- Hari -->
                        <div>
                            <label for="hari" class="block text-sm font-medium text-gray-700">
                                Hari
                            </label>
                            <select name="hari" id="hari" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                                <option value="">-- Pilih Hari --</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                            </select>
                        </div>

                        <!-- Jam -->
                        <div>
                            <label for="jam" class="block text-sm font-medium text-gray-700">
                                Jam
                            </label>
                            <input type="time" name="jam" id="jam" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                        </div>

                        <!-- Ruang -->
                        <div>
                            <label for="ruang_id" class="block text-sm font-medium text-gray-700">
                                Ruang
                            </label>
                            <select name="ruang_id" id="ruang_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                                <option value="">-- Pilih Ruang --</option>
                                @foreach($ruangs as $ruang)
                                    <option value="{{ $ruang->id }}">{{ $ruang->nama_ruang }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tombol Submit -->
                        <div>
                            <button type="submit"
                                class="inline-flex justify-center px-4 py-2 bg-indigo-600 text-white font-medium
                                rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2
                                focus:ring-offset-2 focus:ring-indigo-500">
                                Simpan Jadwal
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
