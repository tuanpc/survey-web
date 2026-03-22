<?php

namespace Database\Seeders;

use App\Models\QuestionCategory;
use App\Models\QuestionTag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class QuestionBankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['General Knowledge', 'Math', 'Science', 'English', 'Coding'];
        
        foreach ($categories as $cat) {
            QuestionCategory::firstOrCreate([
                'name' => $cat,
                'slug' => Str::slug($cat),
            ]);
        }

        $tags = ['Easy', 'Medium', 'Hard', 'Urgent', 'Review Needed'];
        
        foreach ($tags as $tag) {
            QuestionTag::firstOrCreate([
                'name' => $tag,
                'slug' => Str::slug($tag),
            ]);
        }
    }
}
