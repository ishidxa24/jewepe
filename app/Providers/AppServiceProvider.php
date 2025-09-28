<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting; // ← tambahkan

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Semua view otomatis punya variabel $setting
        view()->share('setting', Setting::find(1));
    }
}
