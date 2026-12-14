<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SkillLevelTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_backfills_existing_skills_at_level_boundaries(): void
    {
        $migration = require database_path('migrations/2026_12_02_000000_add_level_to_skills_table.php');
        $migration->down();

        $levels = [
            0 => 'beginner',
            49 => 'beginner',
            50 => 'intermediate',
            89 => 'intermediate',
            90 => 'expert',
            100 => 'expert',
        ];

        foreach ($levels as $score => $level) {
            DB::table('skills')->insert(['name' => "Skill {$score}", 'category' => 'Backend', 'proficiency' => $score]);
        }

        $migration->up();

        foreach ($levels as $score => $level) {
            $this->assertDatabaseHas('skills', ['name' => "Skill {$score}", 'proficiency' => $score, 'level' => $level]);
        }
    }

    public function test_dashboard_saves_three_levels_and_api_serializes_them(): void
    {
        $user = User::factory()->create(['api_key' => 'test-skill-key']);
        $this->actingAs($user);

        foreach (['expert', 'intermediate', 'beginner'] as $level) {
            $this->post(route('dashboard.skills.store'), [
                'name' => ucfirst($level).' skill',
                'category' => 'Backend',
                'level' => $level,
            ])->assertSessionHasNoErrors()->assertRedirect(route('dashboard.skills.index'));
        }

        $id = DB::table('skills')->where('level', 'expert')->value('id');
        $this->put(route('dashboard.skills.update', $id), [
            'name' => 'Expert skill',
            'category' => 'Backend',
            'level' => 'intermediate',
        ])->assertSessionHasNoErrors()->assertRedirect(route('dashboard.skills.index'));

        $this->post(route('dashboard.skills.store'), [
            'name' => 'Invalid skill',
            'category' => 'Backend',
            'level' => 'advanced',
        ])->assertSessionHasErrors('level');

        $this->getJson('/api/v1/skills', ['X-API-KEY' => $user->api_key])
            ->assertOk()
            ->assertJsonCount(3, 'Backend')
            ->assertJsonFragment(['name' => 'Expert skill', 'level' => 'intermediate'])
            ->assertJsonFragment(['name' => 'Beginner skill', 'level' => 'beginner']);
    }
}
