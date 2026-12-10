<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catat Setoran</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8"
         x-data="{
            items: @js(old('items', [['jenis_sampah_id' => '', 'berat_kg' => '']])),
            harga: @js($jenis->pluck('harga_per_kg', 'id')),
            subtotal(i) {
                return (parseFloat(i.berat_kg) || 0) * (parseFloat(this.harga[i.jenis_sampah_id]) || 0);
            },
            total() {
                return this.items.reduce((t, i) => t + this.subtotal(i), 0);
            },
            rp(n) {
                return 'Rp ' + Math.round(n).toLocaleString('id-ID');
            }
         }">

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                <ul class="list-disc ml-5 text-sm">
                    @foreach (collect($errors->all())->unique() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('petugas.setoran.store') }}"
              class="bg-white p-6 shadow sm:rounded-lg space-y-4">
            @csrf

            <div>
                <label class="block text-sm mb-1">Nasabah</label>
                <select name="nasabah_id" class="w-full border-gray-300 rounded">
                    <option value="">Pilih nasabah</option>
                    @foreach ($nasabah as $n)
                        <option value="{{ $n->id }}" @selected(old('nasabah_id') == $n->id)>
                            {{ $n->nomor_nasabah }} - {{ $n->user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}"
                       max="{{ now()->toDateString() }}" class="w-full border-gray-300 rounded">
            </div>

            <div class="space-y-2">
                <label class="block text-sm">Rincian sampah</label>
                <template x-for="(item, index) in items" :key="index">
                    <div class="flex gap-2 items-center">
                        <select :name="`items[${index}][jenis_sampah_id]`" x-model="item.jenis_sampah_id"
                                class="flex-1 border-gray-300 rounded">
                            <option value="">Jenis sampah</option>
                            @foreach ($jenis as $j)
                                <option value="{{ $j->id }}">
                                    {{ $j->nama }} (Rp {{ number_format($j->harga_per_kg, 0, ',', '.') }}/kg)
                                </option>
                            @endforeach
                        </select>
                        <input type="number" step="0.01" min="0.01" placeholder="kg"
                               :name="`items[${index}][berat_kg]`" x-model="item.berat_kg"
                               class="w-24 border-gray-300 rounded">
                        <span class="w-28 text-right text-sm" x-text="rp(subtotal(item))"></span>
                        <button type="button" class="text-red-600"
                                x-show="items.length > 1" @click="items.splice(index, 1)">Hapus</button>
                    </div>
                </template>

                <button type="button" class="text-blue-600 text-sm"
                        @click="items.push({ jenis_sampah_id: '', berat_kg: '' })">
                    + Tambah baris
                </button>
            </div>

            <div class="flex justify-between border-t pt-3 font-semibold">
                <span>Total</span>
                <span x-text="rp(total())"></span>
            </div>

            <div class="flex gap-3">
                <button class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
                <a href="{{ route('petugas.setoran.index') }}" class="px-4 py-2 border rounded">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>