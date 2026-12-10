@php
    $role = auth()->user()->role;

    $icons = [
        'home'     => 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25',
        'trash'    => 'M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0',
        'users'    => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        'download' => 'M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3',
        'upload'   => 'M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5',
        'report'   => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
        'clock'    => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
    ];

    // [label, nama route, pola menu aktif, peran yang boleh, ikon]
    $menu = [
        ['Dashboard', 'dashboard', 'dashboard', ['admin', 'petugas', 'nasabah'], 'home'],
        ['Jenis Sampah', 'admin.jenis-sampah.index', 'admin.jenis-sampah.*', ['admin'], 'trash'],
        ['Nasabah', 'admin.nasabah.index', 'admin.nasabah.*', ['admin'], 'users'],
        ['Setoran', 'petugas.setoran.index', 'petugas.setoran.*', ['admin', 'petugas'], 'download'],
        ['Penarikan', 'petugas.penarikan.index', 'petugas.penarikan.*', ['admin', 'petugas'], 'upload'],
        ['Laporan', 'laporan.setoran', 'laporan.*', ['admin', 'petugas'], 'report'],
        ['Penarikan', 'nasabah.penarikan.index', 'nasabah.penarikan.*', ['nasabah'], 'upload'],
        ['Riwayat Setoran', 'nasabah.setoran.index', 'nasabah.setoran.*', ['nasabah'], 'clock'],
    ];

    // Tampilkan hanya menu sesuai peran DAN yang route-nya sudah terdaftar
    $menu = array_filter($menu, fn ($m) => in_array($role, $m[3]) && \Illuminate\Support\Facades\Route::has($m[1]));
@endphp

<!-- Latar gelap saat sidebar terbuka di HP -->
<div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
     class="fixed inset-0 z-30 bg-gray-900/50 lg:hidden" style="display: none;"></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-40 w-64 flex flex-col bg-emerald-800 text-emerald-50 transform transition-transform duration-200 lg:translate-x-0">

    <!-- Logo -->
    <div class="h-16 flex items-center gap-3 px-6 border-b border-emerald-700">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white">
                <x-application-logo class="h-6 w-6 fill-current text-emerald-700" />
            </span>
            <span class="text-lg font-semibold tracking-tight text-white">Bank Sampah</span>
        </a>
    </div>

    <!-- Menu -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
        <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-emerald-300">Menu</p>

        @foreach ($menu as [$label, $rute, $pola, $peran, $ikon])
            @php $aktif = request()->routeIs($pola); @endphp
            <a href="{{ route($rute) }}"
               class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                      {{ $aktif ? 'bg-emerald-950/60 text-white shadow-inner' : 'text-emerald-100 hover:bg-emerald-700 hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ $aktif ? 'text-emerald-300' : 'text-emerald-300/80 group-hover:text-white' }}"
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$ikon] }}" />
                </svg>
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>

    <!-- Info pengguna di bawah -->
    <div class="border-t border-emerald-700 px-6 py-4">
        <div class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</div>
        <div class="text-xs text-emerald-300">{{ ucfirst($role) }}</div>
    </div>
</aside>