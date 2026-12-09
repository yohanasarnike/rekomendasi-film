<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    private function cekAdmin()
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);
    }

    // DAFTAR PELANGGAN
    public function index(Request $request)
    {
        $this->cekAdmin();

        $pelanggan = Pengguna::where('role', 'pengguna')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id_pengguna')
            ->paginate(10)
            ->withQueryString();

        $totalPelanggan = Pengguna::where('role', 'pengguna')->count();

        return view('admin.pengguna.index', compact(
            'pelanggan',
            'totalPelanggan'
        ));
    }

    // HALAMAN EDIT
    public function edit($id)
    {
        $this->cekAdmin();

        $pelanggan = Pengguna::where('role', 'pengguna')
            ->findOrFail($id);

        return view('admin.pengguna.edit', compact('pelanggan'));
    }

    // SIMPAN PERUBAHAN
    public function update(Request $request, $id)
    {
        $this->cekAdmin();

        $pelanggan = Pengguna::where('role', 'pengguna')
            ->findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('pengguna', 'email')
                    ->ignore($pelanggan->id_pengguna, 'id_pengguna'),
            ],
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $pelanggan->nama = $validated['nama'];
        $pelanggan->email = $validated['email'];

        // Password hanya diganti jika diisi.
        if (!empty($validated['password'])) {
            $pelanggan->password = Hash::make($validated['password']);
        }

        // Role tidak diubah agar akun tetap menjadi pelanggan.
        $pelanggan->save();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    // HAPUS PELANGGAN
    public function destroy($id)
    {
        $this->cekAdmin();

        $pelanggan = Pengguna::where('role', 'pengguna')
            ->findOrFail($id);

        try {
            $pelanggan->delete();

            return redirect()
                ->route('admin.pengguna.index')
                ->with('success', 'Akun pelanggan berhasil dihapus!');

        } catch (QueryException $e) {

            return redirect()
                ->route('admin.pengguna.index')
                ->with('error', 'Akun tidak dapat dihapus karena masih memiliki data yang terhubung, seperti preferensi atau favorit film.');
        }
    }
}
