<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Issue;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::create([
            'name' => 'Project Owner',
            'email' => 'owner@example.com',
            'password' => Hash::make('password'),
        ]);

        $teamMember = User::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
        ]);

        $bugTag = Tag::create(['name' => 'Bug', 'color' => '#EF4444']);
        $featureTag = Tag::create(['name' => 'Feature', 'color' => '#3B82F6']);
        $uiTag = Tag::create(['name' => 'UI/UX', 'color' => '#10B981']);

        $project = Project::create([
            'user_id' => $owner->id,
            'name' => 'Core Issue Tracker Dashboard',
            'description' => 'Primary workspace task and tracker management platform system.',
            'start_date' => '2026-01-01',
            'deadline' => '2026-12-31',
        ]);

        $issue1 = Issue::create([
            'project_id' => $project->id,
            'title' => 'Fix broken middleware routing authentication loop',
            'description' => 'System throws error exceptions inside the routing pipelines during simulation handshakes.',
            'status' => 'open',
            'priority' => 'high',
            'due_date' => '2026-07-15',
        ]);

        $issue2 = Issue::create([
            'project_id' => $project->id,
            'title' => 'Build dynamic AJAX asynchronous table layout views',
            'description' => 'Integrate debounce inputs to dynamically filter results tables without standard browser reloads.',
            'status' => 'in_progress',
            'priority' => 'medium',
            'due_date' => '2026-08-01',
        ]);

        $issue1->tags()->attach([$bugTag->id, $uiTag->id]);
        $issue2->tags()->attach([$featureTag->id]);

        $issue1->assignees()->attach([$owner->id, $teamMember->id]);
    }
}