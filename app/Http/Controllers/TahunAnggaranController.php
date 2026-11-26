<?php

namespace App\Http\Controllers;

use App\Models\Year;
use App\Models\AuditTrail;
use Illuminate\Http\Request;

class TahunAnggaranController extends Controller
{
    public function index()
    {
        $daftarTahun = Year::withCount(['program', 'kegiatan', 'subKegiatan'])->orderByDesc('tahun')->get();
        return view('tahun_anggaran.index', compact('daftarTahun'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'tahun'           => 'required|integer|min:2020|max:2050|unique:tahun_anggaran,tahun',
            'nama'            => 'required|string|max:100',
            'status_anggaran' => 'required|in:DRAFT,VALIDASI,BALANCE,FINAL',
            'catatan'         => 'nullable|string|max:500',
        ], [
            'tahun.unique' => 'Tahun anggaran ini sudah terdaftar.',
        ]);

        $tahun = Year::create([
            'tahun'           => $request->tahun,
            'nama'            => $request->nama,
            'status_anggaran' => $request->status_anggaran,
            'is_aktif'        => false,
            'is_terkunci'     => false,
            'catatan'         => $request->catatan,
        ]);

        AuditTrail::log('TAMBAH', 'Tahun Anggaran', (string)$tahun->tahun, [
            'details' => "Menambahkan tahun anggaran baru TA {$tahun->tahun}",
        ]);

        return redirect()->route('tahun-anggaran.index')->with('sukses', "Tahun Anggaran {$tahun->tahun} berhasil ditambahkan.");
    }

    public function aktifkan(Year $tahun)
    {
        Year::where('id', '!=', $tahun->id)->update(['is_aktif' => false]);
        $tahun->update(['is_aktif' => true]);

        AuditTrail::log('UBAH_STATUS', 'Tahun Anggaran', (string)$tahun->tahun, [
            'details' => "Mengaktifkan tahun anggaran {$tahun->tahun} sebagai tahun aktif sistem.",
        ]);

        return back()->with('sukses', "Tahun Anggaran {$tahun->tahun} sekarang aktif.");
    }

    public function kunci(Year $tahun)
    {
        $tahun->update(['is_terkunci' => !$tahun->is_terkunci]);
        $status = $tahun->is_terkunci ? 'dikunci' : 'dibuka kuncinya';

        AuditTrail::log('UBAH_STATUS', 'Tahun Anggaran', (string)$tahun->tahun, [
            'details' => "Tahun Anggaran {$tahun->tahun} {$status}",
        ]);

        return back()->with('sukses', "Tahun Anggaran {$tahun->tahun} berhasil {$status}.");
    }

    public function hapus(Year $tahun)
    {
        if ($tahun->is_aktif) {
            return back()->with('error', 'Tahun anggaran yang sedang aktif tidak dapat dihapus.');
        }

        $th = $tahun->tahun;
        $tahun->delete();

        AuditTrail::log('HAPUS', 'Tahun Anggaran', (string)$th, [
            'details' => "Menghapus tahun anggaran {$th}",
        ]);

        return back()->with('sukses', "Tahun Anggaran {$th} berhasil dihapus.");
    }
}
