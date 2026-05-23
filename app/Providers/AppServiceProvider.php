<?php

namespace App\Providers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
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
        //
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $notifications = Notification::where('user_id', Auth::user()->id)
                ->where('notification_status', 1)
                ->orderByDesc('created_at')
                ->limit(3)
                ->get();
                $is_all_read = Notification::where('user_id', Auth::user()->id)
                ->where('notification_status', 1)
                ->orderByDesc('created_at')
                ->where('is_Read' , 0)
                ->count();
                $option_show="all";
                
                $view->with([
                    'notification' => $notifications,
                    'user_id' =>Auth::user()->id,
                    'is_all_read' => $is_all_read,
                    // 'option_show' => $option_show
                ]);
            }
        });
    }
}
