
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Pengelolaan Penarikan Saldo
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-800">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="border-b border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Daftar Pengajuan Penarikan
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Kelola pengajuan penarikan saldo dari nasabah.
                    </p>
                </div>

                <div class="overflow-x-auto p-6">
                    <table class="w-full min-w-[900px] text-left text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="p-3">No.</th>
                                <th class="p-3">Nasabah</th>
                                <th class="p-3">Nomor Nasabah</th>
                                <th class="p-3">Tanggal</th>
                                <th class="p-3">Jumlah</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Petugas</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($data as $item)
                                <tr>
                                    <td class="p-3">
                                        {{ $loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}
                                    </td>

                                    <td class="p-3 font-medium">
                                        {{ $item->nasabah?->user?->name ?? '-' }}
                                    </td>

                                    <td class="p-3">
                                        {{ $item->nasabah?->nomor_nasabah ?? '-' }}
                                    </td>

                                    <td class="p-3">
                                        {{ $item->tanggal?->format('d-m-Y') ?? '-' }}
                                    </td>

                                    <td class="p-3 font-semibold">
                                        Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                                    </td>

                                    <td class="p-3">
                                        @if ($item->status === 'menunggu')
                                            <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                                                Menunggu
                                            </span>
                                        @elseif ($item->status === 'disetujui')
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                                Disetujui
                                            </span>
                                        @else
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>

                                    <td class="p-3">
                                        {{ $item->petugas?->name ?? '-' }}
                                    </td>

                                    <td class="p-3">
                                        @if ($item->status === 'menunggu')
                                            <div class="flex items-center gap-2">
                                                <form
                                                    action="{{ route('petugas.penarikan.setujui', $item->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menyetujui penarikan ini?')"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="rounded-md bg-green-600 px-3 py-2 text-xs font-semibold text-white hover:bg-green-700">
                                                        Setujui
                                                    </button>
                                                </form>

                                                <form
                                                    action="{{ route('petugas.penarikan.tolak', $item->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menolak penarikan ini?')"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="rounded-md bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">
                                                        Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-gray-400">Sudah diproses</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-6 text-center text-gray-500">
                                        Belum ada pengajuan penarikan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-200 p-6">
                    {{ $data->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
