<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Nasabah</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        <div class="flex justify-between mb-4 gap-3">
            <a href="{{ route('admin.nasabah.create') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded">Tambah</a>
            <form method="GET" class="flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari nama atau nomor" class="border-gray-300 rounded">
                <button class="px-4 py-2 border rounded">Cari</button>
            </form>
        </div>

        <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="p-3">Nomor</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">No. HP</th>
                        <th class="p-3">Saldo</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr class="border-t">
                            <td class="p-3">{{ $item->nomor_nasabah }}</td>
                            <td class="p-3">{{ $item->user->name }}</td>
                            <td class="p-3">{{ $item->no_hp }}</td>
                            <td class="p-3">Rp {{ number_format($item->saldo, 0, ',', '.') }}</td>
                            <td class="p-3 flex gap-3">
                                <a href="{{ route('admin.nasabah.edit', $item) }}" class="text-blue-600">Ubah</a>
                                <form method="POST" action="{{ route('admin.nasabah.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus nasabah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-3 text-center">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $data->links() }}</div>
    </div>
</x-app-layout>