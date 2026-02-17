<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = file_get_contents(database_path('data/posts.json'));
        $data = json_decode($json, true);

        foreach($data as $item){

            Post::create([
                'title' => $item['title'],
                'content' => $item['body']
            ]);

        }
    }
}
