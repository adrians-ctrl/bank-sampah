
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if ($belumAdaData)
            <div class="p-3 bg-yellow-100 text-yellow-800 rounded">
                Data nasabah Anda belum dibuat. Hubungi admin.
            </div>
        @else

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($kartu as [$label, $nilai])
                    <div class="bg-white p-4 shadow sm:rounded-lg">
                        <div class="text-xs text-gray-500">
                            {{ $label }}
                        </div>
                        <div class="text-lg font-semibold">
                            {{ $nilai }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <h3 class="p-3 font-semibold">Setoran terbaru</h3>

                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Tanggal</th>

                            @unless ($untukNasabah)
                                <th class="p-3">Nasabah</th>
                            @endunless

                            <th class="p-3">Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($terbaru as $item)
                            <tr class="border-t">
                                <td class="p-3">
                                    {{ $item->tanggal->format('d-m-Y') }}
                                </td>

                                @unless ($untukNasabah)
                                    <td class="p-3">
                                        {{ $item->nasabah->nomor_nasabah }}
                                        -
                                        {{ $item->nasabah->user->name }}
                                    </td>
                                @endunless

                                <td class="p-3">
                                    Rp {{ number_format($item->total_nilai, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-3 text-center">
                                    Belum ada setoran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        @endif
    </div>
</x-app-layout>
