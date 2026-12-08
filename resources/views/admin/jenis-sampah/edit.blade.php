
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Jenis Sampah
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('admin.jenis-sampah.update', $jenisSampah->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Nama Sampah</label>

                        <input type="text"
                               name="nama"
                               value="{{ old('nama', $jenisSampah->nama) }}"
                               class="w-full border-gray-300 rounded-md shadow-sm"
                               required>

                        @error('nama')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium mb-2">Harga per Kg (Rp)</label>

                        <input type="number"
                               name="harga_per_kg"
                               value="{{ old('harga_per_kg', $jenisSampah->harga_per_kg) }}"
                               min="0"
                               step="0.01"
                               class="w-full border-gray-300 rounded-md shadow-sm"
                               required>

                        @error('harga_per_kg')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded">
                            Update
                        </button>

                        <a href="{{ route('admin.jenis-sampah.index') }}"
                           class="px-4 py-2 bg-gray-500 text-white rounded">
                            Kembali
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
