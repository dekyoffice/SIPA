<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (file_exists(app_path('Helpers/format.php'))) {
            require_once app_path('Helpers/format.php');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        \Illuminate\Support\Facades\Blade::directive('persen', function ($expression) {
            return "<?php echo format_persen($expression); ?>";
        });

        // Bagikan data dinas dan program aktif ke seluruh view (Dioptimasi dengan static caching per request)
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            static $loaded = false;
            static $cachedDinas = null;
            static $cachedProgram = null;
            static $cachedTahunAktif = null;

            if (!$loaded) {
                try {
                    $cachedTahunAktif = \App\Models\Year::where('is_aktif', true)->first();
                    $tahunId = $cachedTahunAktif?->id;
                    $cachedDinas = \App\Models\Department::when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->first()
                                   ?? \App\Models\Department::first();
                    $cachedProgram = \App\Models\Program::when($tahunId, fn($q) => $q->where('tahun_anggaran_id', $tahunId))->first()
                                   ?? \App\Models\Program::first();
                    $loaded = true;
                } catch (\Throwable $e) {
                    // Jangan crash bila database/tabel belum siap
                }
            }

            $view->with('profilDinas', $cachedDinas);
            $view->with('dinasAktif', $cachedDinas);
            $view->with('programUtama', $cachedProgram);
            if (!isset($view->getData()['tahunAktif'])) {
                $view->with('tahunAktif', $cachedTahunAktif);
            }
        });
    }
}
