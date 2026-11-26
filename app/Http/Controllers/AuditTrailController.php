<?php

namespace App\Http\Controllers;

use App\Models\AuditTrail;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    public function index(Request $request)
    {
        $aksi = $request->query('aksi');
        $modul = $request->query('modul');
        $q = $request->query('q');

        $query = AuditTrail::with('pengguna')
            ->when($aksi, function ($query) use ($aksi) {
                if ($aksi === 'EXPORT' || $aksi === 'EKSPOR') {
                    $query->whereIn('aksi', ['EXPORT', 'EKSPOR']);
                } elseif ($aksi === 'IMPORT' || $aksi === 'IMPOR') {
                    $query->whereIn('aksi', ['IMPORT', 'IMPOR']);
                } else {
                    $query->where('aksi', $aksi);
                }
            })
            ->when($modul, fn($query) => $query->where('jenis_entitas', $modul))
            ->when($q, function ($query) use ($q) {
                $query->where(function ($subQ) use ($q) {
                    $subQ->where('nama_pengguna', 'like', "%{$q}%")
                         ->orWhere('nama_entitas', 'like', "%{$q}%")
                         ->orWhere('detail', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('id');

        $logs = $query->paginate(20)->withQueryString();

        $daftarAksi = AuditTrail::select('aksi')->distinct()->pluck('aksi')->map(function ($a) {
            if ($a === 'EKSPOR') return 'EXPORT';
            if ($a === 'IMPOR') return 'IMPORT';
            return $a;
        })->unique();
        $daftarModul = AuditTrail::select('jenis_entitas')->distinct()->pluck('jenis_entitas');

        return view('audit_trail.index', compact('logs', 'daftarAksi', 'daftarModul', 'aksi', 'modul', 'q'));
    }

    public function export()
    {
        $logs = AuditTrail::orderByDesc('id')->get();
        $csvFileName = 'jejak_audit_sipa_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$csvFileName\"",
        ];

        $handle = fopen('php://output', 'w');
        ob_start();

        fputcsv($handle, ['ID', 'Waktu', 'Pengguna', 'Role', 'Aksi', 'Modul', 'Nama Entitas', 'Detail', 'IP Address']);

        foreach ($logs as $l) {
            fputcsv($handle, [
                $l->id,
                $l->terjadi_pada,
                $l->nama_pengguna,
                $l->role_pengguna,
                $l->aksi,
                $l->jenis_entitas,
                $l->nama_entitas,
                $l->detail,
                $l->alamat_ip,
            ]);
        }

        $csvOutput = ob_get_clean();

        return response($csvOutput, 200, $headers);
    }
}
