<?php
namespace Database\Factories;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
class StudentFactory extends Factory {
    public function definition(): array { return ['name'=>fake()->name(),'email'=>fake()->unique()->safeEmail(),'phone'=>fake()->phoneNumber(),'course_id'=>Course::factory()]; }
}
