<?php

namespace Database\Factories;

use App\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition()
    {
        return [
            'content' => $this->faker->paragraph(),
            'review_id' => $this->faker->numberBetween(1, 10), // Assuming some reviews exist
            'user_id' => $this->faker->numberBetween(1, 10), // Assuming some users exist
            'parent_id' => $this->faker->optional(0.3)->numberBetween(1, 50), // 30% chance of being a reply
        ];
    }
}