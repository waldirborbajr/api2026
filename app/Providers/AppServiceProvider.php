<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        date_default_timezone_set('America/Sao_Paulo');

        Blade::directive('money_format', function ($money) {
            return "<?php echo 'R$ ' . number_format(str_replace(',', '', $money), 2, ',', '.')  ?>";
        });

        Blade::directive('bind_html', function ($value) {
            return "<?php echo nl2br($value);  ?>";
        });
    }
}
