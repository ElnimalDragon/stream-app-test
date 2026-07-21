<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Webhook;
use App\Models\WebhookEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Webhook>
 */
class WebhookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'webhook_event_id' => WebhookEvent::factory(),
            'name' => fake()->words(3, true),
            'destination_url' => fake()->url(),
            'image_url' => fake()->optional()->imageUrl(200, 200, 'business', true),
        ];
    }
}
