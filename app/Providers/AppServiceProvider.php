<?php

namespace App\Providers;

use App\Models\Notifikasi;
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
        // Jumlah notifikasi belum dibaca untuk badge lonceng di layout (FR-16).
        View::composer('layouts.app', function ($view) {
            $view->with('unreadNotif', auth()->check()
                ? Notifikasi::where('id_user', auth()->id())->where('dibaca', false)->count()
                : 0);
        });
    }
}
