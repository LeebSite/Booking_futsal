<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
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
        // Blade directive untuk menangani URL gambar. Helper image_url()
        // sendiri tinggal di app/helpers.php (global namespace, dimuat
        // lewat composer autoload.files) — jangan dideklarasikan di sini.
        Blade::directive('imageUrl', function ($expression) {
            return "<?php echo image_url($expression); ?>";
        });
    }
}
