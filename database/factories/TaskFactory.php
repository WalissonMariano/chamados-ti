<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'category_id' => Category::factory(),
            'code' => (string) fake()->unique()->numberBetween(1, 99999),
            'requested_at' => now(),
            'resolved_at' => null,
            'reporter_id' => User::factory(),
            'assignee_id' => null,
            'severity' => 'medium',
            'status' => 'open',
            'visibility' => 'public',
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'attachment' => null,
        ];
    }
}
