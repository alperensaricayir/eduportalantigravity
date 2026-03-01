<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            $this->command->warn('Admin user not found. Run AdminUserSeeder first.');
            return;
        }

        // Free course
        $freeCourse = Course::firstOrCreate(
            ['title' => 'PHP Temelleri'],
            [
                'description' => 'PHP programlama diline giriş kursu. Sıfırdan başlayarak PHP öğrenin.',
                'is_paid' => false,
                'price' => null,
                'thumbnail' => null,
                'user_id' => $admin->id,
            ]
        );

        // Paid course
        $paidCourse = Course::firstOrCreate(
            ['title' => 'Laravel ile Web Geliştirme'],
            [
                'description' => 'Laravel framework kullanarak modern web uygulamaları geliştirmeyi öğrenin.',
                'is_paid' => true,
                'price' => 299.99,
                'thumbnail' => null,
                'user_id' => $admin->id,
            ]
        );

        // Lessons for free course
        if ($freeCourse->lessons()->count() === 0) {
            $lessons = [
                ['title' => 'PHP\'ye Giriş', 'content' => '<p>PHP nedir? Nasıl çalışır?</p>', 'order' => 1],
                ['title' => 'Değişkenler ve Tipler', 'content' => '<p>PHP\'de veri tipleri ve değişkenler.</p>', 'order' => 2],
                ['title' => 'Kontrol Yapıları', 'content' => '<p>if, else, switch, döngüler.</p>', 'order' => 3],
                ['title' => 'Fonksiyonlar', 'content' => '<p>Fonksiyon tanımlama ve kullanma.</p>', 'order' => 4],
            ];

            foreach ($lessons as $lesson) {
                $freeCourse->lessons()->create($lesson);
            }
        }

        // Lessons for paid course
        if ($paidCourse->lessons()->count() === 0) {
            $lessons = [
                ['title' => 'Laravel Kurulum', 'content' => '<p>Laravel kurulum ve yapılandırma.</p>', 'order' => 1, 'video_url' => null],
                ['title' => 'Routing', 'content' => '<p>Route tanımlama ve parametreler.</p>', 'order' => 2, 'video_url' => null],
                ['title' => 'MVC Mimarisi', 'content' => '<p>Model, View, Controller kavramları.</p>', 'order' => 3, 'video_url' => null],
                ['title' => 'Eloquent ORM', 'content' => '<p>Veritabanı ile Eloquent kullanımı.</p>', 'order' => 4, 'video_url' => null],
                ['title' => 'Blade Şablonları', 'content' => '<p>Blade template engine kullanımı.</p>', 'order' => 5, 'video_url' => null],
            ];

            foreach ($lessons as $lesson) {
                $paidCourse->lessons()->create($lesson);
            }
        }

        $this->command->info('Sample courses and lessons created.');
    }
}
