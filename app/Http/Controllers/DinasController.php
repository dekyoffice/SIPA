<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Year;
use App\Models\AuditTrail;
use Illuminate\Http\Request;

class DinasController extends Controller
{
    public function index()
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $dinas = Department::with('tahunAnggaran')->get();
        return view('dinas.index', compact('dinas', 'tahunAktif'));
    }

    public function store(Request $request)
    {
        if ($request->has('total_anggaran')) {
            $rawPagu = trim((string)$request->total_anggaran);
            $rawPagu = preg_replace('/\.(00|0)$/', '', $rawPagu);
            $rawPagu = preg_replace('/,[0-9]{1,2}$/', '', $rawPagu);
            $cleanPagu = preg_replace('/[^0-9]/', '', $rawPagu);
            $request->merge(['total_anggaran' => $cleanPagu]);
        }

        $request->validate([
            'kode'           => 'required|string|max:50|unique:dinas,kode',
            'nama'           => 'required|string|max:200',
            'total_anggaran' => 'required|numeric|min:0',
            'nama_kepala'    => 'nullable|string|max:150',
            'nip_kepala'     => 'nullable|string|max:50',
            'nama_pejabat'   => 'nullable|string|max:150',
            'nip_pejabat'    => 'nullable|string|max:50',
        ]);

        $tahunAktif = Year::where('is_aktif', true)->first();

        $dinas = Department::create([
            'tahun_anggaran_id' => $tahunAktif?->id ?? 1,
            'kode'              => $request->kode,
            'nama'              => $request->nama,
            'total_anggaran'    => $request->total_anggaran,
            'nama_kepala'       => $request->nama_kepala,
            'nip_kepala'        => $request->nip_kepala,
            'nama_pejabat'      => $request->nama_pejabat,
            'nip_pejabat'       => $request->nip_pejabat,
        ]);

        AuditTrail::log('TAMBAH', 'Dinas', $dinas->nama, [
            'details' => "Menambahkan data SKPD {$dinas->nama}",
        ]);

        return back()->with('sukses', 'Data SKPD berhasil ditambahkan.');
    }

    public function update(Request $request, Department $dinas)
    {
        if ($request->has('total_anggaran')) {
            $rawPagu = trim((string)$request->total_anggaran);
            $rawPagu = preg_replace('/\.(00|0)$/', '', $rawPagu);
            $rawPagu = preg_replace('/,[0-9]{1,2}$/', '', $rawPagu);
            $cleanPagu = preg_replace('/[^0-9]/', '', $rawPagu);
            $request->merge(['total_anggaran' => $cleanPagu]);
        }

        $request->validate([
            'nama'            => 'required|string|max:200',
            'total_anggaran'  => 'required|numeric|min:0',
            'nama_kepala'     => 'nullable|string|max:150',
            'nip_kepala'      => 'nullable|string|max:50',
            'pangkat_kepala'  => 'nullable|string|max:100',
            'nama_pejabat'    => 'nullable|string|max:150',
            'nip_pejabat'     => 'nullable|string|max:50',
            'pangkat_pejabat' => 'nullable|string|max:100',
        ]);

        $dinas->update([
            'nama'            => $request->nama,
            'total_anggaran'  => $request->total_anggaran,
            'nama_kepala'     => $request->nama_kepala,
            'nip_kepala'      => $request->nip_kepala,
            'pangkat_kepala'  => $request->pangkat_kepala,
            'nama_pejabat'    => $request->nama_pejabat,
            'nip_pejabat'     => $request->nip_pejabat,
            'pangkat_pejabat' => $request->pangkat_pejabat,
        ]);

        AuditTrail::log('UBAH', 'Dinas', $dinas->nama, [
            'details' => "Memperbarui profil SKPD {$dinas->nama}",
        ]);

        return back()->with('sukses', 'Profil SKPD berhasil diperbarui.');
    }

    public function destroy(Department $dinas)
    {
        if (Department::count() <= 1) {
            return back()->with('error', 'SKPD tidak dapat dihapus karena merupakan satu-satunya entitas SKPD di sistem.');
        }

        $jumlahProgram = $dinas->program()->count();
        if ($jumlahProgram > 0) {
            return back()->with('error', "SKPD '{$dinas->nama}' tidak dapat dihapus karena masih menaungi {$jumlahProgram} Program Kerja dan seluruh turunan anggarannya (Kegiatan, Sub Kegiatan, Rekening Belanja, dan Transaksi SPJ).");
        }

        try {
            $nama = $dinas->nama;
            $dinas->delete();

            AuditTrail::log('HAPUS', 'Dinas', $nama, [
                'details' => "Menghapus SKPD {$nama}",
            ]);

            return back()->with('sukses', 'Data SKPD berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Gagal menghapus SKPD karena masih memiliki keterikatan relasi data anggaran di dalam database.');
        }
    }
}
