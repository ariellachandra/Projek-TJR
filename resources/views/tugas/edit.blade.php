<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Update Tugas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="container mx-auto mt-5">
                        <h2 class="mb-5 text-2xl font-bold">Update Tugas</h2>

                        <x-auth-session-status class="mb-4" :status="session('success')" />

                        @if ($errors->any())
                            <div class="mb-5 text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('tugas.update', $tugas->id) }}"
                              method="POST"
                              class="p-6 bg-white rounded shadow-md">
                            @csrf
                            @method('PUT')

                            <!-- Judul -->
                            <div class="mb-4">
                                <label class="block font-medium text-gray-700">Judul:</label>
                                <input type="text" name="judul"
                                       value="{{ old('judul', $tugas->judul) }}"
                                       required
                                       class="w-full p-2 mt-2 border-gray-300 rounded-lg
                                       focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-4">
                                <label class="block font-medium text-gray-700">Deskripsi:</label>
                                <textarea name="deskripsi"
                                          class="w-full p-2 mt-2 border-gray-300 rounded-lg
                                          focus:ring-indigo-500 focus:border-indigo-500"
                                          rows="3">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
                            </div>

                            <!-- Deadline -->
                            <div class="mb-4">
                                <label class="block font-medium text-gray-700">Deadline:</label>
                                <input type="date" name="deadline"
                                       value="{{ old('deadline', $tugas->deadline) }}"
                                       class="w-full p-2 mt-2 border-gray-300 rounded-lg
                                       focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <!-- Status -->
                            <div class="mb-6">
                                <label class="block font-medium text-gray-700">Status:</label>
                                <select name="status"
                                        class="w-full p-2 mt-2 border-gray-300 rounded-lg
                                        focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="pending" {{ old('status', $tugas->status) == 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="selesai" {{ old('status', $tugas->status) == 'selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>
                                </select>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                        class="px-4 py-2 text-white bg-indigo-500 rounded hover:bg-indigo-600
                                        focus:ring-2 focus:ring-indigo-500">
                                    Update Tugas
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
