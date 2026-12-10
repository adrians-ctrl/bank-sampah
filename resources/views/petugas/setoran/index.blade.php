<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Setoran</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="flex justify-between mb-4 gap-3 flex-wrap">
            <a href="{{ route('petugas.setoran.create') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded">Catat setoran</a>
            <form method="GET" class="flex gap-2 items-center">
                <input type="date" name="dari" value="{{ request('dari') }}" class="border-gray-300 rounded">
                <span>s.d.</span>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="border-gray-300 rounded">
                <button class="px-4 py-2 border rounded">Filter</button>
            </form>
        </div>

        <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Nasabah</th>
                        <th class="p-3">Petugas</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr class="border-t">
                            <td class="p-3">{{ $item->tanggal->format('d-m-Y') }}</td>
                            <td class="p-3">{{ $item->nasabah->nomor_nasabah }} - {{ $item->nasabah->user->name }}</td>
                            <td class="p-3">{{ $item->petugas->name }}</td>
                            <td class="p-3">Rp {{ number_format($item->total_nilai, 0, ',', '.') }}</td>
                            <td class="p-3">
                                <a href="{{ route('petugas.setoran.show', $item) }}" class="text-blue-600">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-3 text-center">Belum ada setoran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $data->links() }}</div>
    </div>
</x-app-layout>