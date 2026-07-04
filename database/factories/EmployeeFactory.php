<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_name'  => Str::limit(fake()->name(), 20, ''),
            'employee_email' => Str::limit(fake()->unique()->safeEmail(), 20, 80),
            'employee_dob' => fake()->date('Y-m-d'),
            'employee_gender' => fake()->randomElement(['Male', 'Female']),
            'employee_contact' => fake()->numerify('03#########'),
            'employee_address' => fake()->address(),
            'employee_department' => fake()->randomElement([
                'HR Department',
                'Oprations',
                'Finance',
                'Marketing',
                'Sales',
                'IT'
            ])
        ];
    }
}
