<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Tambah Tugas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="container mx-auto mt-5">
                        <h2 class="mb-5 text-2xl font-bold">Buat Tugas Baru</h2>

                        <x-auth-session-status class="mb-4" :status="session('success')" />

                        <form action="{{ route('tugas.store') }}"
                              method="POST" class="space-y-4">

                            @csrf

                            <!-- Judul -->
                            <div class="form-group">
                                <label for="judul" class="block text-sm font-medium text-gray-700">
                                    Judul Tugas
                                </label>
                                <input type="text" id="judul" name="judul"
                                       class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm
                                       focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                       required>
                            </div>

                            <!-- Deskripsi -->
                            <div class="form-group">
                                <label for="deskripsi" class="block text-sm font-medium text-gray-700">
                                    Deskripsi
                                </label>
                                <textarea id="deskripsi" name="deskripsi" rows="3"
                                          class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm
                                          focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                            </div>

                            <!-- Deadline -->
                            <div class="form-group">
                                <label for="deadline" class="block text-sm font-medium text-gray-700">
                                    Deadline
                                </label>
                                <input type="date" id="deadline" name="deadline"
                                       class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm
                                       focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>

                            <!-- Status -->
                            <div class="form-group">
                                <label for="status" class="block text-sm font-medium text-gray-700">
                                    Status
                                </label>
                                <select id="status" name="status"
                                        class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm
                                        focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        required>
                                    <option value="pending">Pending</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>

                            <!-- Submit -->
                            <button type="submit"
                                class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white
                                bg-indigo-600 border border-transparent rounded-md shadow-sm
                                hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Submit
                            </button>
                        </form>

                    </div>

                    @vite('resources/js/app.js')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
