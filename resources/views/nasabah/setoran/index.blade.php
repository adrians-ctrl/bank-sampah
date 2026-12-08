<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Setoran</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-3">
        @forelse ($data as $setoran)
            <details class="bg-white p-4 shadow sm:rounded-lg">
                <summary class="cursor-pointer flex justify-between text-sm">
                    <span>{{ $setoran->tanggal->format('d-m-Y') }}</span>
                    <span class="font-semibold">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</span>
                </summary>
                <table class="min-w-full text-sm mt-3">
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
                </table>
            </details>
        @empty
            <div class="bg-white p-4 shadow sm:rounded-lg text-center text-sm">Belum ada setoran.</div>
        @endforelse

        {{ $data->links() }}
    </div>
</x-app-layout>