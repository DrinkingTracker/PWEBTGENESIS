<?php

namespace App\Providers;

use App\Models\Pembayaran;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // nama bulan & hari tampil dalam Bahasa Indonesia, contoh: "24 Nov 2026"
        Carbon::setLocale('id');

        // @rupiah(20000) di Blade akan menampilkan "Rp20.000"
        Blade::directive('rupiah', function (string $angka) {
            return "<?php echo 'Rp' . number_format($angka, 0, ',', '.'); ?>";
        });

        // jumlah donasi yang menunggu verifikasi, untuk badge di sidebar admin
        View::composer('components.sidebar-admin', function ($view) {
            $view->with('jumlahMenunggu', Pembayaran::where('status', 'menunggu')->count());
        });
    }
}
