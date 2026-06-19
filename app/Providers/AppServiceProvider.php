<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Blade::directive('rupiah', function ($expression) {
            return "<?php echo 'Rp '.number_format((float) ($expression), 0, ',', '.'); ?>";
        });

        View::composer('partials.topbar', function ($view) {
            $user = Auth::user();

            $view->with([
                'navUnread' => $user ? $user->activities()->where('is_read', false)->count() : 0,
                'navActivities' => $user ? $user->activities()->latest()->take(6)->get() : collect(),
                'navBalance' => $user ? $user->balance() : 0,
            ]);
        });
    }
}
