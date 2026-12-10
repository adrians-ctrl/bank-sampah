<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($nasabah) ? 'Ubah' : 'Tambah' }} Nasabah
        </h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto sm:px-6 lg:px-8">
        <form method="POST"
              action="{{ isset($nasabah) ? route('admin.nasabah.update', $nasabah) : route('admin.nasabah.store') }}"
              class="bg-white p-6 shadow sm:rounded-lg space-y-4">
            @csrf
            @isset($nasabah)
                @method('PUT')
            @endisset

            <div>
                <label class="block text-sm mb-1">Nama</label>
                <input type="text" name="name" value="{{ old('name', $nasabah->user->name ?? '') }}"
                       class="w-full border-gray-300 rounded">
                @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $nasabah->user->email ?? '') }}"
                       class="w-full border-gray-300 rounded">
                @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">
                    Password @isset($nasabah) (kosongkan jika tidak diubah) @endisset
                </label>
                <input type="password" name="password" class="w-full border-gray-300 rounded">
                @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $nasabah->alamat ?? '') }}"
                       class="w-full border-gray-300 rounded">
                @error('alamat') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">No. HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $nasabah->no_hp ?? '') }}"
                       class="w-full border-gray-300 rounded">
                @error('no_hp') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <button class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
                <a href="{{ route('admin.nasabah.index') }}" class="px-4 py-2 border rounded">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>