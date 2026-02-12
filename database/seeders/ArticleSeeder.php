<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run()
    {
        DB::table('articles')->insert([
            [
                'id' => Str::uuid(),
                'title' => 'Mengenal Laravel Lebih Dalam',
                'content' => 'Laravel adalah framework PHP yang sangat populer di kalangan developer.',
                'author' => 'John Doe',
                'photo' => 'laravel-intro.jpg',
            ],
            [
                'id' => Str::uuid(),
                'title' => 'Membangun Aplikasi dengan Vue.js',
                'content' => 'Vue.js adalah framework JavaScript yang ringan dan mudah digunakan.',
                'author' => 'Jane Doe',
                'photo' => 'vuejs-app.jpg',
            ],
            [
                'id' => Str::uuid(),
                'title' => 'Pengenalan ke Database MySQL',
                'content' => 'MySQL adalah sistem manajemen database yang populer dan banyak digunakan.',
                'author' => 'Alice Smith',
                'photo' => 'mysql-guide.jpg',
            ],
        ]);
    }
}
