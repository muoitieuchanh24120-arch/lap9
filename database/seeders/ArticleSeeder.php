<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::create([
            'title' => 'Bài viết đầu tiên',
            'body'  => 'Nội dung chi tiết của bài viết đầu tiên.',
            'tags'  => 'laravel, php',
        ]);

        Article::create([
            'title' => 'Học Laravel cơ bản',
            'body'  => 'Hướng dẫn Laravel cho người mới bắt đầu.',
            'tags'  => 'laravel, beginner',
        ]);
    }
}