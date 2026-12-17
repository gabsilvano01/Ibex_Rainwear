<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Blade;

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
        /*
        |--------------------------------------------------------------------------
        | FORMAT RUPIAH IBEX RAINWEAR
        |--------------------------------------------------------------------------
        |
        | Penggunaan di Blade:
        | @rupiah($product->price)
        |
        | Contoh:
        | 30000       menjadi Rp30.000
        | 1500000     menjadi Rp1.500.000
        | 0           menjadi Rp0
        | -50000      menjadi -Rp50.000
        |
        */

        Blade::directive('rupiah', function ($expression) {
            return "<?php
                \$__rupiahValue = (float) ({$expression});

                echo (\$__rupiahValue < 0 ? '-Rp' : 'Rp')
                    . number_format(
                        abs(\$__rupiahValue),
                        0,
                        ',',
                        '.'
                    );
            ?>";
        });

        /*
        |--------------------------------------------------------------------------
        | HTTPS CLOUDFLARE
        |--------------------------------------------------------------------------
        |
        | Pertahankan pengaturan HTTPS yang sudah digunakan.
        |
        */

        if (request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }
    }
}
