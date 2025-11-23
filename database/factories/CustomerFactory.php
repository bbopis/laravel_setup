<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Customer;

class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lastName = $this->faker->lastName;
        $firstName = $this->faker->firstName;
        $contact = $this->faker->phoneNumber;
        return [
            'first_name' => substr($lastName, 0, 30),
            'last_name' => substr($firstName, 0, 30),
            'contact' => substr($contact, 0, 15),
            'address' => fake()->address()
        ];
    }
}
