<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Department;
use App\Models\Year;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProgramController extends Controller
{
    public function index()
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        $daftarProgram = Program::with(['kegiatan.subKegiatan'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->get()
            ->map(function ($prog) {
                $realisasi = DB::table('transaksi_realisasi')
                    ->where('program_id', $prog->id)
                    ->sum('jumlah');

                $prog->total_realisasi = $realisasi;
                $prog->sisa_pagu = $prog->pagu - $realisasi;
                $prog->persen_serapan = $prog->pagu > 0 ? round(($realisasi / $prog->pagu) * 100, 2) : 0;
                return $prog;
            });

        $dinas = Department::all();

        return view('program.index', compact('daftarProgram', 'tahunAktif', 'dinas'));
    }

    public function store(Request $request)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id ?? 1;

        $request->validate([
            'kode'       => [
                'required',
                'string',
                'max:50',
                Rule::unique('program', 'kode')->where('tahun_anggaran_id', $tahunId),
            ],
            'nama'       => 'required|string|max:255',
            'pagu'       => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'status'     => 'required|in:Aktif,Tidak Aktif',
        ], [
            'kode.required' => 'Kode Program wajib diisi.',
            'kode.unique'   => 'Kode Program sudah terdaftar pada tahun anggaran aktif. Gunakan kode yang berbeda.',
            'nama.required' => 'Nama Program wajib diisi.',
            'pagu.required' => 'Pagu Program wajib diisi.',
            'pagu.min'      => 'Pagu Program tidak boleh bernilai negatif.',
        ]);

        $dept = Department::first();

        $program = Program::create([
            'tahun_anggaran_id' => $tahunId,
            'dinas_id'          => $dept?->id ?? 1,
            'kode'              => $request->kode,
            'nama'              => $request->nama,
            'pagu'              => $request->pagu,
            'keterangan'        => $request->keterangan,
            'status'            => $request->status,
        ]);

        AuditTrail::log('TAMBAH', 'Program', $program->nama, [
            'year_id' => $tahunId,
            'details' => "Menambahkan Program baru: {$program->kode} - {$program->nama}",
        ]);

        return back()->with('sukses', "Program {$program->nama} berhasil ditambahkan.");
    }

    public function update(Request $request, Program $program)
    {
        $tahunId = $program->tahun_anggaran_id ?? Year::where('is_aktif', true)->value('id') ?? 1;

        $request->validate([
            'kode'       => [
                'required',
                'string',
                'max:50',
                Rule::unique('program', 'kode')
                    ->where('tahun_anggaran_id', $tahunId)
                    ->ignore($program->id),
            ],
            'nama'       => 'required|string|max:255',
            'pagu'       => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'status'     => 'required|in:Aktif,Tidak Aktif',
        ], [
            'kode.required' => 'Kode Program wajib diisi.',
            'kode.unique'   => 'Kode Program sudah terdaftar pada tahun anggaran ini. Gunakan kode yang berbeda.',
            'nama.required' => 'Nama Program wajib diisi.',
            'pagu.required' => 'Pagu Program wajib diisi.',
            'pagu.min'      => 'Pagu Program tidak boleh bernilai negatif.',
        ]);

        $program->update([
            'kode'       => $request->kode,
            'nama'       => $request->nama,
            'pagu'       => $request->pagu,
            'keterangan' => $request->keterangan,
            'status'     => $request->status,
        ]);

        AuditTrail::log('UBAH', 'Program', $program->nama, [
            'details' => "Memperbarui Program: {$program->kode} - {$program->nama}",
        ]);

        return back()->with('sukses', "Program {$program->nama} berhasil diperbarui.");
    }

    public function destroy(Program $program)
    {
        $countKeg = $program->kegiatan()->count();
        if ($countKeg > 0) {
            return back()->with('error', "Gagal menghapus: Program '{$program->nama}' memiliki {$countKeg} Kegiatan aktif. Hapus Kegiatan terlebih dahulu.");
        }

        $nama = $program->nama;
        $kode = $program->kode;
        $pagu = $program->pagu;

        AuditTrail::log('HAPUS', 'Program', $nama, [
            'details' => "Menghapus Program {$kode} - {$nama} (Pagu: Rp " . number_format($pagu, 0, ',', '.') . ")",
        ]);

        $program->delete();

        return back()->with('sukses', "Program {$nama} berhasil dihapus.");
    }
}
