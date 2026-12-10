<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Setoran #{{ $setoran->id }}</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 shadow sm:rounded-lg space-y-4">
            <dl class="grid grid-cols-2 gap-2 text-sm">
                <dt>Tanggal</dt><dd>{{ $setoran->tanggal->format('d-m-Y') }}</dd>
                <dt>Nasabah</dt><dd>{{ $setoran->nasabah->nomor_nasabah }} - {{ $setoran->nasabah->user->name }}</dd>
                <dt>Petugas</dt><dd>{{ $setoran->petugas->name }}</dd>
            </dl>

            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="p-2">Jenis</th>
                        <th class="p-2">Berat (kg)</th>
                        <th class="p-2">Harga/kg</th>
                        <th class="p-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($setoran->details as $d)
                        <tr class="border-t">
                            <td class="p-2">{{ $d->jenisSampah->nama }}</td>
                            <td class="p-2">{{ rtrim(rtrim(number_format($d->berat_kg, 2, ',', '.'), '0'), ',') }}</td>
                            <td class="p-2">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                            <td class="p-2 text-right">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t font-semibold">
                        <td colspan="3" class="p-2">Total</td>
                        <td class="p-2 text-right">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>

            <div class="flex gap-3 print:hidden">
                <a href="{{ route('petugas.setoran.index') }}" class="px-4 py-2 border rounded">Kembali</a>
                <button onclick="window.print()" class="px-4 py-2 bg-gray-800 text-white rounded">Cetak</button>
            </div>
        </div>
    </div>
</x-app-layout>