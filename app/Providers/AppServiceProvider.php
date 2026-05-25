<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Branding;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void 
    {
        // Default logo path
        $siteLogo = asset('assets/img/logo_01.jpeg');

        try {
            if (!app()->runningInConsole() && Schema::hasTable('brandings')) {
                $data = Branding::where('key_name', 'site_logo')->first();
                if ($data && $data->file_path) {
                    $siteLogo = asset('storage/' . $data->file_path);
                }
            }
        } catch (\Exception $e) { }

        // Is variable name ko ab change nahi karna
        View::share('globalLogo', $siteLogo);
    }
}