<?php

namespace App\Providers;

use App\Models\Conversation;
use App\Models\Payment;
use Illuminate\Support\Facades\Route;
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
        Route::bind('payment', function (string $value) {
            $payment = Payment::query()->findOrFail($value);
            if (! auth()->check() || (int) $payment->user_id !== (int) auth()->id()) {
                abort(404);
            }

            return $payment;
        });

        Route::bind('conversation', function (string $value) {
            return Conversation::query()
                ->where('id', $value)
                ->where('user_id', auth()->id())
                ->firstOrFail();
        });
    }
}
