<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EdtechSeeder extends Seeder
{
    public function run(): void
    {
        $instructor = User::factory()->create([
            'name' => 'Alex Morgan',
            'email' => 'instructor@example.com',
        ]);

        $categories = collect([
            ['name' => 'Language', 'slug' => 'language', 'icon_url' => null],
            ['name' => 'Painting', 'slug' => 'painting', 'icon_url' => null],
            ['name' => 'Design', 'slug' => 'design', 'icon_url' => null],
            ['name' => 'Coding', 'slug' => 'coding', 'icon_url' => null],
            ['name' => 'Music', 'slug' => 'music', 'icon_url' => null],
        ])->map(fn (array $row) => Category::create($row));

        $design = $categories->firstWhere('slug', 'design');
        $coding = $categories->firstWhere('slug', 'coding');

        $productDesign = Course::create([
            'category_id' => $design->id,
            'instructor_id' => $instructor->id,
            'title' => 'Product Design v1.0',
            'slug' => 'product-design-v1',
            'description' => 'End-to-end product thinking — research, UX, and UI craft for real products.',
            'price_cents' => 7400,
            'currency' => 'USD',
            'thumbnail_url' => null,
            'duration_minutes' => 960,
            'lesson_count' => 3,
            'popularity_score' => 120,
            'is_featured' => true,
            'published_at' => now()->subDays(10),
        ]);

        $javaCourse = Course::create([
            'category_id' => $coding->id,
            'instructor_id' => $instructor->id,
            'title' => 'Java Development',
            'slug' => 'java-development',
            'description' => 'Java core, OOP, and backend patterns for shipping production services.',
            'price_cents' => 19000,
            'currency' => 'USD',
            'thumbnail_url' => null,
            'duration_minutes' => 16 * 60,
            'lesson_count' => 1,
            'popularity_score' => 95,
            'is_featured' => true,
            'published_at' => now()->subDays(3),
        ]);

        foreach (
            [
                ['Welcome to the Course', 15, true],
                ['Process overview', 20, false],
                ['Research & insights', 25, false],
            ] as $i => [$title, $mins, $preview]
        ) {
            Lesson::create([
                'course_id' => $productDesign->id,
                'title' => $title,
                'sort_order' => $i + 1,
                'duration_minutes' => $mins,
                'video_url' => 'https://example.com/videos/'.Str::slug($title).'.mp4',
                'is_free_preview' => $preview,
            ]);
        }

        Lesson::create([
            'course_id' => $javaCourse->id,
            'title' => 'Java ecosystem setup',
            'sort_order' => 1,
            'duration_minutes' => 12,
            'video_url' => 'https://example.com/videos/java-setup.mp4',
            'is_free_preview' => true,
        ]);
    }
}
