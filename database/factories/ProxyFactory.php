<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProxyFactory extends Factory
{
    protected $model = \App\Models\Proxy::class;

    public function definition(): array
    {
        return [
            'ip' => $this->faker->ipv4(),
            'port' => $this->faker->numberBetween(80, 65535),
            'protocol' => $this->faker->randomElement(['http', 'https', 'socks4', 'socks5']),
            'country' => $this->faker->countryCode(),
            'speed' => $this->faker->randomFloat(3, 0.1, 5),
            'status' => $this->faker->boolean(),
            'last_checked_at' => $this->faker->dateTimeBetween('-1 week', 'now')
        ];
    }
}
