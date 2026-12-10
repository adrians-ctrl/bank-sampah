<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class NasabahController extends Controller
{
    public function index(Request $request)
    {
        $data = Nasabah::with('user')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nomor_nasabah', 'like', "%{$q}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
                });
            })
            ->orderBy('nomor_nasabah')
            ->paginate(10)
            ->withQueryString();

        return view('admin.nasabah.index', compact('data'));
    }

    public function create()
    {
        return view('admin.nasabah.form');
    }

    public function store(Request $request)
    {
        $valid = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($valid) {
            $user = User::create([
                'name' => $valid['name'],
                'email' => $valid['email'],
                'password' => Hash::make($valid['password']),
                'role' => 'nasabah',
            ]);

            Nasabah::create([
                'user_id' => $user->id,
                'nomor_nasabah' => $this->nomorBaru(),
                'alamat' => $valid['alamat'],
                'no_hp' => $valid['no_hp'],
            ]);
        });

        return redirect()->route('admin.nasabah.index')
            ->with('success', 'Nasabah berhasil ditambahkan.');
    }

    public function edit(Nasabah $nasabah)
    {
        $nasabah->load('user');
        return view('admin.nasabah.form', compact('nasabah'));
    }

    public function update(Request $request, Nasabah $nasabah)
    {
        $valid = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($nasabah->user_id)],
            'password' => ['nullable', 'string', 'min:8'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($valid, $nasabah) {
            $dataUser = ['name' => $valid['name'], 'email' => $valid['email']];
            if (! empty($valid['password'])) {
                $dataUser['password'] = Hash::make($valid['password']);
            }
            $nasabah->user->update($dataUser);

            $nasabah->update([
                'alamat' => $valid['alamat'],
                'no_hp' => $valid['no_hp'],
            ]);
        });

        return redirect()->route('admin.nasabah.index')
            ->with('success', 'Data nasabah berhasil diperbarui.');
    }

    public function destroy(Nasabah $nasabah)
    {
        try {
            $nasabah->user->delete(); // data nasabah ikut terhapus (cascade)
        } catch (QueryException $e) {
            return back()->with('error', 'Nasabah tidak dapat dihapus karena sudah memiliki riwayat setoran atau penarikan.');
        }

        return back()->with('success', 'Nasabah berhasil dihapus.');
    }

    private function nomorBaru(): string
    {
        $terakhir = Nasabah::lockForUpdate()->max('nomor_nasabah');
        $urutan = $terakhir ? ((int) substr($terakhir, 4)) + 1 : 1;

        return 'NSB-' . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    }
}