<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Program;
use App\Models\Year;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = Year::where('is_aktif', true)->first();
        $tahunId = $tahunAktif?->id;

        $filterProgram = $request->query('program_id');

        $daftarKegiatan = Activity::with(['program', 'subKegiatan'])
            ->when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))
            ->when($filterProgram, fn($q) => $q->where('program_id', $filterProgram))
            ->get()
            ->map(function ($keg) {
                $realisasi = DB::table('transaksi_realisasi')
                    ->where('kegiatan_id', $keg->id)
                    ->sum('jumlah');

                $keg->total_realisasi = $realisasi;
                $keg->sisa_pagu = $keg->pagu - $realisasi;
                $keg->persen_serapan = $keg->pagu > 0 ? round(($realisasi / $keg->pagu) * 100, 2) : 0;
                return $keg;
            });

        $daftarProgram = Program::when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->get();

        return view('kegiatan.index', compact('daftarKegiatan', 'daftarProgram', 'filterProgram', 'tahunAktif'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'program_id' => 'required|exists:program,id',
            'kode'       => [
                'required',
                'string',
                'max:50',
                Rule::unique('kegiatan', 'kode')->where('program_id', $request->program_id),
            ],
            'nama'       => 'required|string|max:255',
            'pagu'       => 'required|numeric|min:0',
            'target'     => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'status'     => 'required|in:Belum Dimulai,Dalam Proses,Selesai,Ditunda',
        ], [
            'program_id.required' => 'Program induk wajib dipilih.',
            'program_id.exists'   => 'Program yang dipilih tidak valid.',
            'kode.required'       => 'Kode Kegiatan wajib diisi.',
            'kode.unique'         => 'Kode Kegiatan sudah terdaftar pada Program ini. Gunakan kode yang berbeda.',
            'nama.required'       => 'Nama Kegiatan wajib diisi.',
            'pagu.required'       => 'Pagu Kegiatan wajib diisi.',
            'pagu.min'            => 'Pagu Kegiatan tidak boleh bernilai negatif.',
        ]);

        $tahunAktif = Year::where('is_aktif', true)->first();

        $kegiatan = Activity::create([
            'tahun_anggaran_id' => $tahunAktif?->id ?? 1,
            'program_id'        => $request->program_id,
            'kode'              => $request->kode,
            'nama'              => $request->nama,
            'pagu'              => $request->pagu,
            'target'            => $request->target,
            'keterangan'        => $request->keterangan,
            'status'            => $request->status,
        ]);

        AuditTrail::log('TAMBAH', 'Kegiatan', $kegiatan->nama, [
            'details' => "Menambahkan Kegiatan baru {$kegiatan->kode} - {$kegiatan->nama}",
        ]);

        return back()->with('sukses', "Kegiatan {$kegiatan->nama} berhasil ditambahkan.");
    }

    public function update(Request $request, Activity $kegiatan)
    {
        $request->validate([
            'program_id' => 'required|exists:program,id',
            'kode'       => [
                'required',
                'string',
                'max:50',
                Rule::unique('kegiatan', 'kode')
                    ->where('program_id', $request->program_id)
                    ->ignore($kegiatan->id),
            ],
            'nama'       => 'required|string|max:255',
            'pagu'       => 'required|numeric|min:0',
            'target'     => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'status'     => 'required|in:Belum Dimulai,Dalam Proses,Selesai,Ditunda',
        ], [
            'program_id.required' => 'Program induk wajib dipilih.',
            'program_id.exists'   => 'Program yang dipilih tidak valid.',
            'kode.required'       => 'Kode Kegiatan wajib diisi.',
            'kode.unique'         => 'Kode Kegiatan sudah terdaftar pada Program ini. Gunakan kode yang berbeda.',
            'nama.required'       => 'Nama Kegiatan wajib diisi.',
            'pagu.required'       => 'Pagu Kegiatan wajib diisi.',
            'pagu.min'            => 'Pagu Kegiatan tidak boleh bernilai negatif.',
        ]);

        $kegiatan->update([
            'program_id' => $request->program_id,
            'kode'       => $request->kode,
            'nama'       => $request->nama,
            'pagu'       => $request->pagu,
            'target'     => $request->target,
            'keterangan' => $request->keterangan,
            'status'     => $request->status,
        ]);

        AuditTrail::log('UBAH', 'Kegiatan', $kegiatan->nama, [
            'details' => "Memperbarui Kegiatan {$kegiatan->kode} - {$kegiatan->nama}",
        ]);

        return back()->with('sukses', "Kegiatan {$kegiatan->nama} berhasil diperbarui.");
    }

    public function destroy(Activity $kegiatan)
    {
        $countSub = $kegiatan->subKegiatan()->count();
        if ($countSub > 0) {
            return back()->with('error', "Gagal menghapus: Kegiatan '{$kegiatan->nama}' memiliki {$countSub} Sub Kegiatan aktif. Hapus Sub Kegiatan terlebih dahulu.");
        }

        $nama = $kegiatan->nama;
        $kode = $kegiatan->kode;
        $pagu = $kegiatan->pagu;

        AuditTrail::log('HAPUS', 'Kegiatan', $nama, [
            'details' => "Menghapus Kegiatan {$kode} - {$nama} (Pagu: Rp " . number_format($pagu, 0, ',', '.') . ")",
        ]);

        $kegiatan->delete();

        return back()->with('sukses', "Kegiatan {$nama} berhasil dihapus.");
    }
}
