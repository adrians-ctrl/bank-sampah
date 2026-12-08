<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RiwayatSetoranController extends Controller
{
    public function index(Request $request)
    {
        $nasabah = $request->user()->nasabah;
        abort_if(! $nasabah, 403, 'Data nasabah tidak ditemukan.');

        $data = $nasabah->setoran()
            ->with('details.jenisSampah')
            ->latest('tanggal')->latest('id')
            ->paginate(10);

        return view('nasabah.setoran.index', compact('nasabah', 'data'));
    }
}