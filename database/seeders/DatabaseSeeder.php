<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Issue;
use App\Models\Tag;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tags = collect([
            ['name' => 'Bug', 'color' => '#EF4444'],
            ['name' => 'Feature', 'color' => '#3B82F6'],
            ['name' => 'Refactor', 'color' => '#10B981'],
            ['name' => 'Documentation', 'color' => '#F59E0B'],
        ])->map(fn($tag) => Tag::create($tag));

        // Create Seed Sample Datasets
        Project::factory(3)->create()->each(function ($project) use ($tags) {
            Issue::factory(5)->create(['project_id' => $project->id])->each(function ($issue) use ($tags) {
                // Attach random tags
                $issue->tags()->attach($tags->random(rand(1, 2))->pluck('id'));
                // Seed comments
                Comment::factory(8)->create(['issue_id' => $issue->id]);
            });
        });
    }
}