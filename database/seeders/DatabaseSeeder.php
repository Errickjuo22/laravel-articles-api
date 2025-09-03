<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\User;
use App\Models\Article;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $articles = Article::factory(15)->create();
        $articles->each(function ($article) {
            Image::factory(4)->create([
                'imageable_id' => $article->id,
                'imageable_type' => Article::class,
            ]);
        });

        $users = User::factory(15)->create();
        $users->each(function ($user) {
            Image::factory()->create([
                'imageable_id' => $user->id,
                'imageable_type' => User::class,
            ]);
        });

        $articles = Article::factory(10)->make()->each(function ($article) use ($users) {
            $article->user_id = $users->random()->id;
            $article->save();
        });
    }
}
