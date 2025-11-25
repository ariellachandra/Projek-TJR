<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 leading-tight">
            {{ __('Daftar Tugas') }}
        </h2>
    </x-slot>

    <div class="container mx-auto p-4">

        <!-- Notifikasi -->
        @if (session('success'))
            <div class="mb-4 bg-green-100 text-green-700 p-3 rounded-lg">
                {{ session('success') }}
            </div>
        @elseif(session('error'))
            <div class="mb-4 bg-red-100 text-red-600 p-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <!-- Search & Tambah -->
        <form method="GET" action="{{ route('tugas.index') }}" class="mb-4 flex items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari tugas..."
                class="w-1/3 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
            <button type="submit"
                class="bg-pink-400 text-white px-4 py-2 rounded-lg shadow hover:bg-pink-500">
                Cari
            </button>
            <a href="{{ route('tugas.create') }}"
                class="ml-auto bg-pink-400 text-white px-4 py-2 rounded-lg shadow hover:bg-pink-500">
                Tambah Tugas
            </a>
        </form>

        <!-- List Tugas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($tugas as $t)
                <div class="bg-white p-4 rounded-lg shadow border">
                    <h3 class="font-semibold text-lg">{{ $t->judul }}</h3>
                    <p class="text-gray-600">{{ $t->deskripsi ?? '-' }}</p>
                    <p class="text-gray-600">Deadline: {{ $t->deadline ?? '-' }}</p>
                    <p class="mt-1">
                        Status: 
                        <span class="{{ $t->status === 'selesai' ? 'text-green-600' : 'text-yellow-600' }}">
                            {{ ucfirst($t->status) }}
                        </span>
                    </p>

                    <div class="mt-3 flex gap-2 flex-wrap">
                        <a href="{{ route('tugas.show', $t) }}"
                            class="text-blue-600 hover:text-blue-800">Detail</a>
                        <a href="{{ route('tugas.edit', $t) }}"
                            class="text-blue-600 hover:text-blue-800">Edit</a>
                        <form method="POST" action="{{ route('tugas.destroy', $t) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-red-600 hover:text-red-800"
                                onclick="return confirm('Yakin ingin menghapus tugas ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-red-600 font-semibold">
                    Tidak ada tugas ditemukan
                </p>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $tugas->appends(['search' => request('search')])->links() }}
        </div>

    </div>
</x-app-layout>
