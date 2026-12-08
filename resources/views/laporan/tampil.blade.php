<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $judul }}</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <div class="flex gap-4 text-sm">
            <a href="{{ route('laporan.setoran') }}"
               class="{{ request()->routeIs('laporan.setoran') ? 'font-semibold underline' : 'text-blue-600' }}">Laporan Setoran</a>
            <a href="{{ route('laporan.penarikan') }}"
               class="{{ request()->routeIs('laporan.penarikan') ? 'font-semibold underline' : 'text-blue-600' }}">Laporan Penarikan</a>
        </div>

        @if ($errors->any())
            <div class="p-3 bg-red-100 text-red-800 rounded text-sm">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="GET" action="{{ route($rute) }}" class="flex flex-wrap gap-2 items-end">
            <div>
                <label class="block text-sm mb-1">Dari</label>
                <input type="date" name="dari" value="{{ $dari }}" class="border-gray-300 rounded">
            </div>
            <div>
                <label class="block text-sm mb-1">Sampai</label>
                <input type="date" name="sampai" value="{{ $sampai }}" class="border-gray-300 rounded">
            </div>
            <button class="px-4 py-2 bg-gray-800 text-white rounded">Tampilkan</button>
            <a href="{{ route($rute, ['dari' => $dari, 'sampai' => $sampai, 'pdf' => 1]) }}"
               class="px-4 py-2 border rounded">Unduh PDF</a>
        </form>

        <div class="bg-white p-6 shadow sm:rounded-lg overflow-x-auto">
            @include($isi)
        </div>
    </div>
</x-app-layout>