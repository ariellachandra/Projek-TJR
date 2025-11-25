<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 leading-tight">
            {{ __('Daftar Jadwal Kuliah') }}
        </h2>
    </x-slot>

    <div class="container mx-auto p-4">

        <!-- Notifikasi -->
        @if (session('success'))
            <div class="mb-4 bg-green-100 text-green-700 p-3 rounded-lg">
                {{ session('success') }}
            </div>
        @elseif (session('error'))
            <div class="mb-4 bg-red-100 text-red-600 p-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <!-- Tambah Jadwal -->
        <div class="mb-4">
            <a href="{{ route('jadwal.create') }}"
                class="bg-pink-400 text-white px-4 py-2 rounded-lg shadow hover:bg-pink-500">
                Tambah Jadwal
            </a>
        </div>

        <!-- List Jadwal -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($jadwals as $j)
                <div class="bg-white p-4 rounded-lg shadow border">
                    <h3 class="font-semibold text-lg">{{ $j->mata_kuliah }}</h3>
                    <p class="text-gray-600">{{ $j->hari }} • {{ $j->jam }}</p>
                    <p class="text-gray-600">Ruang: {{ $j->ruang->nama_ruang }}</p>

                    <div class="mt-3 flex gap-2">
                        <a href="{{ route('jadwal.edit', $j) }}"
                            class="text-blue-600 hover:text-blue-800">Edit</a>
                        <form method="POST" action="{{ route('jadwal.destroy', $j) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-red-600 hover:text-red-800"
                                onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-red-600 font-semibold">
                    Tidak ada jadwal ditemukan
                </p>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $jadwals->links() }}
        </div>

    </div>
</x-app-layout>
