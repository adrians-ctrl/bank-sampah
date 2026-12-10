<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Penarikan Saldo</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 shadow sm:rounded-lg mb-4 text-sm space-y-1">
            <div>Saldo: <strong>Rp {{ number_format($nasabah->saldo, 0, ',', '.') }}</strong></div>
            <div>Saldo tersedia untuk ditarik: <strong>Rp {{ number_format($tersedia, 0, ',', '.') }}</strong></div>
        </div>

        <a href="{{ route('nasabah.penarikan.create') }}"
           class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded">Ajukan penarikan</a>

        <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Jumlah</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr class="border-t">
                            <td class="p-3">{{ $item->tanggal->format('d-m-Y') }}</td>
                            <td class="p-3">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            <td class="p-3 capitalize">{{ $item->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="p-3 text-center">Belum ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $data->links() }}</div>
    </div>
</x-app-layout>