<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ajukan Penarikan</h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('nasabah.penarikan.store') }}"
              class="bg-white p-6 shadow sm:rounded-lg space-y-4">
            @csrf

            <p class="text-sm">
                Saldo tersedia: <strong>Rp {{ number_format($tersedia, 0, ',', '.') }}</strong><br>
                Penarikan minimal: Rp {{ number_format($minimal, 0, ',', '.') }}
            </p>

            <div>
                <label class="block text-sm mb-1">Jumlah (Rp)</label>
                <input type="number" name="jumlah" value="{{ old('jumlah') }}"
                       class="w-full border-gray-300 rounded">
                @error('jumlah') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <button class="px-4 py-2 bg-gray-800 text-white rounded">Kirim</button>
                <a href="{{ route('nasabah.penarikan.index') }}" class="px-4 py-2 border rounded">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>