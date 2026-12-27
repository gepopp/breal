<?php

namespace Database\Factories;

use App\Enums\BlogTagEnum;
use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BlogPost>
 */
class BlogPostFactory extends Factory
{
    protected $model = BlogPost::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ['de' => $this->faker->unique()->sentence(), 'en' => $this->faker->unique()->sentence()],
            'body' => ['de' => '<p>Ein fertiger Text.</p>', 'en' => '<p>A finished text.</p>'],
            'tags' => [$this->faker->randomElement(BlogTagEnum::cases())->value],
            'related' => [],
            'published_at' => now()->subDay(),
        ];
    }
}
