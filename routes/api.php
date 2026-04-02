<?php

use App\Http\Controllers\Api\AiGuestChatController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ConversationController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\LearningStatsController;
use App\Http\Controllers\Api\LessonProgressController;
use App\Http\Controllers\Api\MyCourseController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OnboardingController;
use App\Http\Controllers\Api\OtpController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PasswordController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SocialAuthController;
use App\Http\Controllers\Api\SupportTicketController;
use Illuminate\Support\Facades\Route;

/*
| The web frontend in this repo calls `/api/...` (via `resources/js/edtech/api.js`).
| Some mobile builds call `/api/v1/...`. To support both without breaking either,
| we register the same routes twice: once at `/api/*` and once at `/api/v1/*`.
*/

Route::get('/onboarding', [OnboardingController::class, 'index']);

Route::post('/auth/signup', [AuthController::class, 'signup']);
Route::post('/auth/send-otp', [OtpController::class, 'send']);
Route::post('/auth/verify-otp', [OtpController::class, 'verify']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/forgot-password', [PasswordController::class, 'forgot']);
Route::post('/auth/reset-password', [PasswordController::class, 'reset']);
// Backward-compatible fallback paths used by older clients.
Route::post('/password/forgot', [PasswordController::class, 'forgot']);
Route::post('/password/reset', [PasswordController::class, 'reset']);

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect']);
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback']);

Route::get('/courses/categories', [CategoryController::class, 'index']);
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{course}', [CourseController::class, 'show']);
Route::get('/courses/{course}/lessons', [CourseController::class, 'lessons']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh-token', [AuthController::class, 'refreshToken']);
    Route::post('/auth/change-password', [AuthController::class, 'changePassword']);

    Route::get('/me', [ProfileController::class, 'show']);
    Route::post('/me', [ProfileController::class, 'update']);
    Route::put('/me', [ProfileController::class, 'update']);
    Route::patch('/me', [ProfileController::class, 'update']);
    Route::post('/me/avatar', [ProfileController::class, 'uploadAvatar']);

    Route::get('/me/settings', [ProfileController::class, 'showSettings']);
    Route::post('/me/settings', [ProfileController::class, 'updateSettings']);
    Route::put('/me/settings', [ProfileController::class, 'updateSettings']);

    Route::get('/home/dashboard', DashboardController::class);
    Route::get('/me/stats', LearningStatsController::class);
    Route::get('/me/my-courses', MyCourseController::class);
    Route::get('/me/favourites', [FavoriteController::class, 'index']);

    Route::post('/me/favourites/lessons/{lesson}', [FavoriteController::class, 'storeLesson']);
    Route::delete('/me/favourites/lessons/{lesson}', [FavoriteController::class, 'destroyLesson']);

    Route::post('/courses/{course}/favourite', [FavoriteController::class, 'store']);
    Route::delete('/courses/{course}/favourite', [FavoriteController::class, 'destroy']);

    Route::get('/courses/{course}/progress', [CourseController::class, 'progress']);
    Route::post('/courses/{course}/purchase', [CourseController::class, 'purchase']);
    Route::post('/courses/{course}/lessons/{lesson}/progress', [LessonProgressController::class, 'storeForCourse']);

    Route::get('/payments/methods', [PaymentController::class, 'methods']);
    Route::post('/payments/checkout', [PaymentController::class, 'checkout']);
    Route::post('/payments/verify-pin', [PaymentController::class, 'verifyPin']);
    Route::get('/payments/{payment}', [PaymentController::class, 'show']);

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/read', [NotificationController::class, 'markManyRead']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead']);

    Route::get('/messages/conversations', [ConversationController::class, 'index']);
    Route::get('/messages/{conversation}', [ConversationController::class, 'show']);
    Route::post('/messages/{conversation}', [ConversationController::class, 'send']);

    Route::post('/ai/guest-chat', AiGuestChatController::class);

    Route::post('/support/tickets', [SupportTicketController::class, 'store']);
});

Route::prefix('v1')->group(function (): void {
    Route::get('/onboarding', [OnboardingController::class, 'index']);

    Route::post('/auth/signup', [AuthController::class, 'signup']);
    Route::post('/auth/send-otp', [OtpController::class, 'send']);
    Route::post('/auth/verify-otp', [OtpController::class, 'verify']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/forgot-password', [PasswordController::class, 'forgot']);
    Route::post('/auth/reset-password', [PasswordController::class, 'reset']);
    Route::post('/password/forgot', [PasswordController::class, 'forgot']);
    Route::post('/password/reset', [PasswordController::class, 'reset']);

    Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect']);
    Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback']);

    Route::get('/courses/categories', [CategoryController::class, 'index']);
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{course}', [CourseController::class, 'show']);
    Route::get('/courses/{course}/lessons', [CourseController::class, 'lessons']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/refresh-token', [AuthController::class, 'refreshToken']);
        Route::post('/auth/change-password', [AuthController::class, 'changePassword']);

        Route::get('/me', [ProfileController::class, 'show']);
        Route::post('/me', [ProfileController::class, 'update']);
        Route::put('/me', [ProfileController::class, 'update']);
        Route::patch('/me', [ProfileController::class, 'update']);
        Route::post('/me/avatar', [ProfileController::class, 'uploadAvatar']);

        Route::get('/me/settings', [ProfileController::class, 'showSettings']);
        Route::post('/me/settings', [ProfileController::class, 'updateSettings']);
        Route::put('/me/settings', [ProfileController::class, 'updateSettings']);

        Route::get('/home/dashboard', DashboardController::class);
        Route::get('/me/stats', LearningStatsController::class);
        Route::get('/me/my-courses', MyCourseController::class);
        Route::get('/me/favourites', [FavoriteController::class, 'index']);

        Route::post('/me/favourites/lessons/{lesson}', [FavoriteController::class, 'storeLesson']);
        Route::delete('/me/favourites/lessons/{lesson}', [FavoriteController::class, 'destroyLesson']);

        Route::post('/courses/{course}/favourite', [FavoriteController::class, 'store']);
        Route::delete('/courses/{course}/favourite', [FavoriteController::class, 'destroy']);

        Route::get('/courses/{course}/progress', [CourseController::class, 'progress']);
        Route::post('/courses/{course}/purchase', [CourseController::class, 'purchase']);
        Route::post('/courses/{course}/lessons/{lesson}/progress', [LessonProgressController::class, 'storeForCourse']);

        Route::get('/payments/methods', [PaymentController::class, 'methods']);
        Route::post('/payments/checkout', [PaymentController::class, 'checkout']);
        Route::post('/payments/verify-pin', [PaymentController::class, 'verifyPin']);
        Route::get('/payments/{payment}', [PaymentController::class, 'show']);

        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
        Route::post('/notifications/read', [NotificationController::class, 'markManyRead']);
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead']);

        Route::get('/messages/conversations', [ConversationController::class, 'index']);
        Route::get('/messages/{conversation}', [ConversationController::class, 'show']);
        Route::post('/messages/{conversation}', [ConversationController::class, 'send']);

        Route::post('/ai/guest-chat', AiGuestChatController::class);

        Route::post('/support/tickets', [SupportTicketController::class, 'store']);
    });
});
