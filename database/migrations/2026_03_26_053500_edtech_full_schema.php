<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string('password')->nullable()->change();
            $table->string('phone', 32)->nullable()->unique()->after('email');
            $table->timestamp('phone_verified_at')->nullable()->after('phone');
            $table->string('avatar_url')->nullable()->after('phone_verified_at');
            $table->string('provider')->nullable()->after('avatar_url');
            $table->string('provider_id')->nullable()->after('provider');
            $table->string('transaction_pin')->nullable()->after('password');
            $table->timestamp('last_seen_at')->nullable()->after('transaction_pin');
            $table->index(['provider', 'provider_id']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon_url')->nullable();
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price_cents')->default(0);
            $table->string('currency', 3)->default('USD');
            $table->string('thumbnail_url')->nullable();
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->unsignedSmallInteger('lesson_count')->default(0);
            $table->unsignedInteger('popularity_score')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->string('video_url')->nullable();
            $table->boolean('is_free_preview')->default(false);
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('completed_lessons_count')->default(0);
            $table->unsignedInteger('time_spent_minutes')->default(0);
            $table->timestamp('last_accessed_at')->nullable();
            $table->unique(['user_id', 'course_id']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('amount_cents');
            $table->string('currency', 3)->default('USD');
            $table->string('status', 32)->default('pending');
            $table->string('gateway', 32)->nullable();
            $table->string('gateway_reference')->nullable();
            $table->json('meta')->nullable();
        });

        Schema::dropIfExists('notifications');

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('course_user_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'course_id']);
        });

        Schema::create('otp_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('phone', 32)->index();
            $table->string('code', 8);
            $table->timestamp('expires_at');
            $table->timestamps();
        });

        Schema::create('lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('watched_seconds')->default(0);
            $table->boolean('completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'lesson_id']);
        });

        Schema::create('learning_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('session_date');
            $table->unsignedInteger('minutes')->default(0);
            $table->timestamps();
            $table->unique(['user_id', 'session_date']);
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('recipient_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['sender_id', 'recipient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('learning_sessions');
        Schema::dropIfExists('lesson_progress');
        Schema::dropIfExists('otp_verifications');
        Schema::dropIfExists('course_user_favorites');

        Schema::dropIfExists('notifications');
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['course_id']);
            $table->dropColumn([
                'user_id', 'course_id', 'amount_cents', 'currency',
                'status', 'gateway', 'gateway_reference', 'meta',
            ]);
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['course_id']);
            $table->dropColumn([
                'user_id', 'course_id', 'completed_lessons_count',
                'time_spent_minutes', 'last_accessed_at',
            ]);
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropColumn([
                'course_id', 'title', 'sort_order', 'duration_minutes',
                'video_url', 'is_free_preview',
            ]);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropForeign(['instructor_id']);
            $table->dropColumn([
                'category_id', 'instructor_id', 'title', 'slug', 'description',
                'price_cents', 'currency', 'thumbnail_url', 'duration_minutes',
                'lesson_count', 'popularity_score', 'is_featured', 'published_at',
            ]);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['name', 'slug', 'icon_url']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['provider', 'provider_id']);
            $table->dropColumn([
                'phone', 'phone_verified_at', 'avatar_url', 'provider',
                'provider_id', 'transaction_pin', 'last_seen_at',
            ]);
        });
    }
};
