<?php

namespace App\Http\Controllers;

use App\Models\Year;
use App\Models\Department;
use App\Models\Program;
use App\Models\Activity;
use App\Models\SubActivity;
use App\Models\Account;
use App\Models\CashBudget;
use App\Models\MonthlyTarget;
use App\Models\RealizationTransaction;
use App\Models\PerformanceIndicator;
use App\Models\PhysicalRealization;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function index()
    {
        $tahunAktif = Year::where('is_aktif', true)->first();

        $stats = [
            'program'   => Program::count(),
            'kegiatan'  => Activity::count(),
            'sub'       => SubActivity::count(),
            'rekening'  => Account::count(),
            'spj'       => RealizationTransaction::count(),
            'audit'     => AuditTrail::count(),
        ];

        return view('backup.index', compact('stats', 'tahunAktif'));
    }

    public function exportJson()
    {
        $data = [
            'exported_at'  => now()->toIso8601String(),
            'app'          => 'SIPA - Sistem Pengendalian Anggaran',
            'years'        => Year::all(),
            'departments'  => Department::all(),
            'programs'     => Program::all(),
            'activities'   => Activity::all(),
            'subActivities'=> SubActivity::all(),
            'accounts'     => Account::all(),
            'cashBudgets'  => CashBudget::all(),
            'monthlyTargets'=> MonthlyTarget::all(),
            'realizations' => RealizationTransaction::all(),
            'indicators'   => PerformanceIndicator::all(),
            'physicals'    => PhysicalRealization::all(),
        ];

        $filename = 'backup_sipa_' . date('Ymd_His') . '.json';

        AuditTrail::log('EXPORT', 'Database', 'Backup JSON', [
            'details' => "Mengunduh cadangan basis data lengkap ({$filename})",
        ]);

        return response()->json($data, 200, [
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function exportCsv()
    {
        $subKegiatan = SubActivity::with(['kegiatan.program', 'rekeningBelanja'])->get();
        $filename = 'rekapitulasi_sipa_' . date('Ymd_His') . '.csv';

        $handle = fopen('php://output', 'w');
        ob_start();

        fputcsv($handle, ['Kode Sub Kegiatan', 'Nama Sub Kegiatan', 'Program', 'Kegiatan', 'Pagu DPA (IDR)', 'Realisasi (IDR)', 'Sisa (IDR)', 'Serapan (%)']);

        foreach ($subKegiatan as $s) {
            $realisasi = DB::table('transaksi_realisasi')->where('sub_kegiatan_id', $s->id)->sum('jumlah');
            $sisa = $s->pagu - $realisasi;
            $persen = $s->pagu > 0 ? round(($realisasi / $s->pagu) * 100, 2) : 0;

            fputcsv($handle, [
                $s->kode,
                $s->nama,
                $s->kegiatan?->program?->nama ?? '-',
                $s->kegiatan?->nama ?? '-',
                $s->pagu,
                $realisasi,
                $sisa,
                $persen . '%',
            ]);
        }

        $csv = ob_get_clean();

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function importJson(Request $request)
    {
        return back()->with('error', 'Fitur pemulihan basis data otomatis belum tersedia. Hubungi Administrator Basis Data untuk prosedur pemulihan data manual.');
    }
}
