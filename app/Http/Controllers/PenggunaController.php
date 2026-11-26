<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = User::orderBy('role')->orderBy('nama_lengkap')->paginate(15);
        return view('pengguna.index', compact('pengguna'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'username'     => 'required|string|max:50|unique:pengguna,username',
            'nama_lengkap' => 'required|string|max:150',
            'email'        => 'required|email|max:150|unique:pengguna,email',
            'password'     => 'required|string|min:6',
            'role'         => ['required', Rule::in(['SUPERADMIN', 'OPERATOR', 'VIEWER'])],
            'nip'          => 'nullable|string|max:50',
            'jabatan'      => 'nullable|string|max:100',
            'bidang'       => 'nullable|string|max:100',
        ], [
            'username.unique' => 'Username ini sudah terdaftar.',
            'email.unique'    => 'Email ini sudah terdaftar.',
            'password.min'    => 'Kata sandi minimal 6 karakter.',
        ]);

        $user = User::create([
            'username'     => $request->username,
            'nama_lengkap' => $request->nama_lengkap,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'role'         => $request->role,
            'nip'          => $request->nip,
            'jabatan'      => $request->jabatan,
            'bidang'       => $request->bidang ?? 'Bidang Aplikasi Informatika',
            'is_aktif'     => true,
        ]);

        AuditTrail::log('TAMBAH', 'Pengguna', $user->nama_lengkap, [
            'details' => "Menambahkan pengguna baru {$user->username} dengan role {$user->role}",
        ]);

        return redirect()->route('pengguna.index')->with('sukses', "Pengguna {$user->nama_lengkap} berhasil ditambahkan.");
    }

    public function update(Request $request, User $pengguna)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'email'        => ['required', 'email', 'max:150', Rule::unique('pengguna')->ignore($pengguna->id)],
            'role'         => ['required', Rule::in(['SUPERADMIN', 'OPERATOR', 'VIEWER'])],
            'nip'          => 'nullable|string|max:50',
            'jabatan'      => 'nullable|string|max:100',
            'bidang'       => 'nullable|string|max:100',
            'password'     => 'nullable|string|min:6',
        ]);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'email'        => $request->email,
            'role'         => $request->role,
            'nip'          => $request->nip,
            'jabatan'      => $request->jabatan,
            'bidang'       => $request->bidang,
        ];

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        $pengguna->update($data);

        AuditTrail::log('UBAH', 'Pengguna', $pengguna->nama_lengkap, [
            'details' => "Memperbarui profil pengguna {$pengguna->username}",
        ]);

        return redirect()->route('pengguna.index')->with('sukses', "Data pengguna {$pengguna->nama_lengkap} berhasil diperbarui.");
    }

    public function toggleAktif(User $pengguna)
    {
        if ($pengguna->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $pengguna->update(['is_aktif' => !$pengguna->is_aktif]);
        $statusTeks = $pengguna->is_aktif ? 'diaktifkan' : 'dinonaktifkan';

        AuditTrail::log('UBAH_STATUS', 'Pengguna', $pengguna->nama_lengkap, [
            'details' => "Status akun {$pengguna->username} {$statusTeks}",
        ]);

        return back()->with('sukses', "Akun {$pengguna->nama_lengkap} berhasil {$statusTeks}.");
    }

    public function hapus(User $pengguna)
    {
        if ($pengguna->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $nama = $pengguna->nama_lengkap;
        $pengguna->delete();

        AuditTrail::log('HAPUS', 'Pengguna', $nama, [
            'details' => "Menghapus akun pengguna {$nama}",
        ]);

        return back()->with('sukses', "Pengguna {$nama} berhasil dihapus.");
    }
}
