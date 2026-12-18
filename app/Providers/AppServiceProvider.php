<?php

namespace App\Providers;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {

    }

    public function boot(): void
    {
        View::composer(['layouts.app', 'components.*'], function ($view) {
            if (Auth::check() && Auth::user()->isStaff()) {
                $view->with('jumlah_menunggu', Booking::query()->where('status_pinjam', 'Menunggu')->count());
            } else {
                $view->with('jumlah_menunggu', 0);
            }
        });
    }
}
