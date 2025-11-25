<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Edit Jadwal') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 bg-white">

                    <h2 class="text-2xl font-bold mb-6">Edit Jadwal</h2>

                    <x-auth-session-status class="mb-4" :status="session('success')" />

                    <!-- Error Alert -->
                    @if ($errors->any())
                        <div class="mb-4 text-sm text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <!-- Mata Kuliah -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Mata Kuliah</label>
                            <input type="text" name="mata_kuliah"
                                   value="{{ old('mata_kuliah', $jadwal->mata_kuliah) }}"
                                   required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                   focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                        </div>

                        <!-- Hari -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Hari</label>
                            <select name="hari" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                                <option value="">-- Pilih Hari --</option>

                                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                                    <option value="{{ $hari }}"
                                        {{ old('hari', $jadwal->hari) == $hari ? 'selected' : '' }}>
                                        {{ $hari }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Jam -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jam</label>
                            <input type="time" name="jam"
                                   value="{{ old('jam', $jadwal->jam) }}"
                                   required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                   focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                        </div>

                        <!-- Ruang -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ruang</label>
                            <select name="ruang_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">

                                <option value="">-- Pilih Ruang --</option>

                                @foreach($ruangs as $ruang)
                                    <option value="{{ $ruang->id }}"
                                        {{ old('ruang_id', $jadwal->ruang_id) == $ruang->id ? 'selected' : '' }}>
                                        {{ $ruang->nama_ruang }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Submit -->
                        <div class="flex justify-end">
                            <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white font-medium rounded-md shadow-sm
                                hover:bg-indigo-700 focus:outline-none focus:ring-2
                                focus:ring-offset-2 focus:ring-indigo-500">
                                Update Jadwal
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
