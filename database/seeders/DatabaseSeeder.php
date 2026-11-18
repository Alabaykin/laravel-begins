<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $category = Category::firstOrCreate(['name' => 'Новости бюро']);
            $laravelTag = Tag::firstOrCreate(['name' => 'Laravel']);
            $phpTag = Tag::firstOrCreate(['name' => 'PHP']);

            $post = Post::firstOrCreate(['title' => 'Добро пожаловать в Бюро заявок'], [
                'content' => 'Теперь заявки хранятся в базе данных. Публикации можно относить к категориям, отмечать тегами и обсуждать в комментариях.',
                'category_id' => $category->id,
                'is_published' => true,
            ]);

            $post->tags()->syncWithoutDetaching([$laravelTag->id, $phpTag->id]);
            $post->comments()->firstOrCreate(['body' => 'Первая публикация учебного приложения.']);
        });
    }
}