<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Website;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Website>
 */
class WebsiteFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'url' => $this->faker->url(),
            'is_active' => true,
        ];
    }
}
