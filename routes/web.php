<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('app.onboarding'));

Route::get('/login', fn () => view('app.auth.login'));
Route::get('/signup', fn () => view('app.auth.signup'));
Route::get('/forgot', fn () => view('app.auth.forgot'));
Route::get('/otp', fn () => view('app.auth.otp'));

Route::get('/social/{provider}', function (string $provider) {
    return redirect("/api/v1/auth/{$provider}/redirect");
})->whereIn('provider', ['google', 'facebook']);

Route::get('/social/{provider}/callback', function (string $provider) {
    return view('app.social.callback', ['provider' => $provider]);
})->whereIn('provider', ['google', 'facebook']);

Route::prefix('app')->group(function (): void {
    Route::get('/dashboard', fn () => view('app.learn.dashboard'));
    Route::get('/courses', fn () => view('app.learn.courses'));
    Route::get('/courses/{courseId}', fn (int $courseId) => view('app.learn.course-detail', ['courseId' => $courseId]));

    Route::get('/me/courses', fn () => view('app.me.my-courses'));
    Route::get('/favorites', fn () => view('app.me.favorites'));
    Route::get('/notifications', fn () => view('app.comm.notifications'));
    Route::get('/messages', fn () => view('app.comm.messages'));
    Route::get('/account', fn () => view('app.me.account'));

    Route::get('/checkout/{courseId}', fn (int $courseId) => view('app.payments.checkout', ['courseId' => $courseId]));
});
