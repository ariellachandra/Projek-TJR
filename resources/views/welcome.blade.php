<x-guest-layout>

    <!-- Judul -->
    <h1 class="text-4xl md:text-5xl font-bold mb-4 text-pink-600 text-center">
        Atur Tugas & Jadwal Kuliahmu <br> dengan Mudah!
    </h1>

    <!-- Deskripsi -->
    <p class="text-white mb-6 text-center">
        Catat daftar tugas, lihat jadwal mata kuliah, dan cek ruang kuliahmu dengan cepat.
    </p>
    
    <!-- Gambar -->
    <div class="mb-6">
        <img src="{{ asset('images/mymelody.png') }}" alt="My Melody" class="mx-auto w-48 md:w-56">
    </div>

    <!-- Tombol -->
    <div class="flex flex-col sm:flex-row justify-center gap-4 w-full">
        <a href="{{ route('register') }}" 
           class="px-6 py-3 bg-pink-500 hover:bg-pink-600 rounded-lg font-semibold text-white text-center">
            Daftar Sekarang
        </a>
        <a href="{{ route('login') }}" 
           class="px-6 py-3 bg-white hover:bg-pink-100 hover:border-pink-500 rounded-lg font-semibold text-pink-600 text-center">
            Login
        </a>
    </div>

</x-guest-layout>