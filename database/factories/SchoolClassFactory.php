<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolClassFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'PPLG X-1',
                'PPLG X-2',
                'PPLG XI-1',
                'PPLG XI-2',
                'PPLG XI-3',
                'TKJ X-1',
                'TKJ XI-1',
                'DKV X-1',
                'DKV XI-1',
                'MPLB X-1',
                'MPLB XI-1',
                'Bahasa XII',
            ]),
        ];
    }
}
