<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Detail Tugas') }}
        </h2>
    </x-slot>

    <div class="container mx-auto p-4">
        <div class="overflow-x-auto rounded-lg bg-white p-6 shadow-md">

            <!-- Back button -->
            <a href="{{ route('tugas.index') }}" class="text-blue-500 hover:underline">← Back</a>

            <div class="mt-4">
                <h3 class="mb-4 text-2xl font-semibold">{{ $tugas->judul }}</h3>

                <p><strong>ID:</strong> {{ $tugas->id }}</p>
                <p><strong>Deskripsi:</strong> {{ $tugas->deskripsi }}</p>
                <p><strong>Deadline:</strong> {{ $tugas->deadline ?? '-' }}</p>
                <p>
                    <strong>Status:</strong>
                    <span class="{{ $tugas->status == 'selesai' ? 'text-green-600' : 'text-yellow-600' }}">
                        {{ ucfirst($tugas->status) }}
                    </span>
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
