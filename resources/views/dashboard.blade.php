<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <!-- Judul -->
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 leading-tight">
                {{ __('Beranda') }}
            </h2>

            <div class="flex gap-3">
                <!-- GitHub -->
                <a href="https://github.com/ariellachandra" target="_blank" class="text-gray-600 hover:text-black">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 0C5.372 0 0 5.372 0 12c0 5.303 3.438 9.8 8.205 11.387.6.113.82-.26.82-.577v-2.234c-3.338.726-4.033-1.61-4.033-1.61-.546-1.387-1.333-1.756-1.333-1.756-1.09-.745.082-.73.082-.73 1.205.085 1.84 1.238 1.84 1.238 1.07 1.834 2.807 1.304 3.492.997.108-.775.418-1.305.762-1.605-2.665-.305-5.467-1.334-5.467-5.933 0-1.31.468-2.382 1.236-3.222-.124-.303-.536-1.523.117-3.176 0 0 1.008-.322 3.3 1.23a11.49 11.49 0 013.003-.404c1.02.005 2.045.138 3.003.404 2.29-1.552 3.296-1.23 3.296-1.23.655 1.653.243 2.873.12 3.176.77.84 1.235 1.912 1.235 3.222 0 4.61-2.807 5.625-5.479 5.921.43.37.813 1.096.813 2.21v3.276c0 .32.218.694.825.576C20.565 21.796 24 17.3 24 12c0-6.628-5.372-12-12-12z"/>
                    </svg>
                </a>

                <!-- Instagram -->
                <a href="https://instagram.com/ariellachh" target="_blank" class="text-gray-600 hover:text-pink-500">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.17.054 1.967.24 2.428.403a4.92 4.92 0 011.77 1.027 4.918 4.918 0 011.027 1.77c.163.461.349 1.258.403 2.428.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.054 1.17-.24 1.967-.403 2.428a4.92 4.92 0 01-1.027 1.77 4.918 4.918 0 01-1.77 1.027c-.461.163-1.258.349-2.428.403-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.054-1.967-.24-2.428-.403a4.918 4.918 0 01-1.77-1.027 4.92 4.92 0 01-1.027-1.77c-.163-.461-.349-1.258-.403-2.428C2.175 15.747 2.163 15.367 2.163 12s.012-3.584.07-4.85c.054-1.17.24-1.967.403-2.428a4.92 4.92 0 011.027-1.77 4.918 4.918 0 011.77-1.027c.461-.163 1.258-.349 2.428-.403C8.416 2.175 8.796 2.163 12 2.163zm0-2.163C8.741 0 8.332.012 7.052.07 5.775.127 4.708.27 3.828.54a6.905 6.905 0 00-2.51 1.03A6.905 6.905 0 00.54 4.088c-.27.88-.413 1.947-.47 3.224C.012 8.332 0 8.741 0 12s.012 3.668.07 4.948c.057 1.277.2 2.344.47 3.224a6.905 6.905 0 001.03 2.51 6.905 6.905 0 002.51 1.03c.88.27 1.947.413 3.224.47C8.332 23.988 8.741 24 12 24s3.668-.012 4.948-.07c1.277-.057 2.344-.2 3.224-.47a6.905 6.905 0 002.51-1.03 6.905 6.905 0 001.03-2.51c.27-.88.413-1.947.47-3.224.058-1.28.07-1.689.07-4.948s-.012-3.668-.07-4.948c-.057-1.277-.2-2.344-.47-3.224a6.905 6.905 0 00-1.03-2.51 6.905 6.905 0 00-2.51-1.03c-.88-.27-1.947-.413-3.224-.47C15.668.012 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zm0 10.162a3.999 3.999 0 110-7.998 3.999 3.999 0 010 7.998zm6.406-11.845a1.44 1.44 0 11-2.881 0 1.44 1.44 0 012.881 0z"/>
                    </svg>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 space-y-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Biodata -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p>Haloooo! Ini data diri aku :D</p>
                    <br>
                    <p>Nama       : Ariella Chandra Naya</p>
                    <p>NPM        : 2310631170006</p>
                    <p>Kelas      : 5F Informatika</p>
                    <p>Mata Kuliah: Framework Pemrograman Web</p>
                </div>
            </div>

            <!-- Statistik Tugas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-pink-100 p-6 rounded-xl shadow text-center">
                    <p class="text-sm font-medium text-pink-700">Tugas Pending</p>
                    <p class="text-3xl font-bold text-pink-800">{{ $pendingTasks ?? 0 }}</p>
                </div>
                <div class="bg-pink-100 p-6 rounded-xl shadow text-center">
                    <p class="text-sm font-medium text-pink-700">Tugas Selesai</p>
                    <p class="text-3xl font-bold text-pink-800">{{ $completedTasks ?? 0 }}</p>
                </div>
                <div class="bg-pink-100 p-6 rounded-xl shadow text-center">
                    <p class="text-sm font-medium text-pink-700">Total Tugas</p>
                    <p class="text-3xl font-bold text-pink-800">{{ $totalTasks ?? 0 }}</p>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('tugas.index') }}" class="px-6 py-3 bg-pink-100 text-pink-700 font-semibold rounded-lg hover:bg-pink-200 text-center">
                    Lihat Tugas
                </a>
                <a href="{{ route('jadwal.index') }}" class="px-6 py-3 bg-pink-100 text-pink-700 font-semibold rounded-lg hover:bg-pink-200 text-center">
                    Lihat Jadwal
                </a>
                <a href="{{ route('ruang.index') }}" class="px-6 py-3 bg-pink-100 text-pink-700 font-semibold rounded-lg hover:bg-pink-200 text-center">
                    Lihat Ruang
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
