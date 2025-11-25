<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-pink-700 text-center">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Statistik Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                <!-- Total Users -->
                <div class="bg-pink-100 border border-pink-200 p-6 rounded-xl shadow text-center">
                    <p class="text-sm font-medium text-pink-700">Total User</p>
                    <p class="text-3xl font-bold text-pink-800">{{ $totalUsers }}</p>
                </div>

                <!-- Total Tugas -->
                <div class="bg-pink-100 border border-pink-200 p-6 rounded-xl shadow text-center">
                    <p class="text-sm font-medium text-pink-700">Total Tugas</p>
                    <p class="text-3xl font-bold text-pink-800">{{ $totalTugas }}</p>
                </div>

                <!-- Total Ruang -->
                <div class="bg-pink-100 border border-pink-200 p-6 rounded-xl shadow text-center">
                    <p class="text-sm font-medium text-pink-700">Total Ruang</p>
                    <p class="text-3xl font-bold text-pink-800">{{ $totalRuang }}</p>
                </div>

                <!-- Total Jadwal -->
                <div class="bg-pink-100 border border-pink-200 p-6 rounded-xl shadow text-center">
                    <p class="text-sm font-medium text-pink-700">Total Jadwal</p>
                    <p class="text-3xl font-bold text-pink-800">{{ $totalJadwal }}</p>
                </div>

            </div>

            <!-- Optional: List User -->
            <div class="mt-10 bg-white p-6 rounded-xl shadow border border-pink-100">
                <h3 class="text-xl font-bold text-pink-700 mb-4 text-center">Daftar User</h3>

                <table class="w-full border border-pink-200 rounded-lg overflow-hidden">
                    <thead class="bg-pink-200 text-pink-900">
                        <tr>
                            <th class="px-4 py-2 border border-pink-300">ID</th>
                            <th class="px-4 py-2 border border-pink-300">Nama</th>
                            <th class="px-4 py-2 border border-pink-300">Email</th>
                            <th class="px-4 py-2 border border-pink-300">Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\User::all() as $user)
                            <tr class="text-center hover:bg-pink-50">
                                <td class="px-4 py-2 border border-pink-200">{{ $user->id }}</td>
                                <td class="px-4 py-2 border border-pink-200">{{ $user->name }}</td>
                                <td class="px-4 py-2 border border-pink-200">{{ $user->email }}</td>
                                <td class="px-4 py-2 border border-pink-200">{{ $user->role }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
