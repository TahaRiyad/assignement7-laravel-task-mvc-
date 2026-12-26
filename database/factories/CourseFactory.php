<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class CourseFactory extends Factory {
    public function definition(): array { return ['title'=>fake()->unique()->words(3,true),'description'=>fake()->sentence(),'price'=>fake()->randomFloat(2,0,1000),'duration'=>fake()->numberBetween(1,80)]; }
}
