
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Jenis Sampah
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-semibold">Daftar Jenis Sampah</h3>

                    <a href="{{ route('admin.jenis-sampah.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        + Tambah Jenis Sampah
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="p-3 border">No</th>
                                <th class="p-3 border">Nama Sampah</th>
                                <th class="p-3 border">Harga per Kg</th>
                                <th class="p-3 border text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($jenisSampah as $item)
                                <tr>
                                    <td class="p-3 border">
                                        {{ $jenisSampah->firstItem() + $loop->index }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $item->nama }}
                                    </td>

                                    <td class="p-3 border">
                                        Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}
                                    </td>

                                    <td class="p-3 border">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('admin.jenis-sampah.edit', $item->id) }}"
                                               class="px-3 py-1 bg-yellow-500 text-white rounded">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.jenis-sampah.destroy', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus jenis sampah ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-1 bg-red-600 text-white rounded">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-5 text-center text-gray-500">
                                        Belum ada data jenis sampah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $jenisSampah->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
