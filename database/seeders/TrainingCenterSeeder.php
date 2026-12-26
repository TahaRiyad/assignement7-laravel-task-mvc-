<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainingCenterSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $courses = [
                ['PHP Fundamentals', 'Variables, forms, sessions and working with MySQL databases.', 1800, 30],
                ['Laravel Web Development', 'MVC, routing, Blade templates, Eloquent ORM and authentication basics.', 3500, 48],
                ['Python Programming', 'Python basics, functions, files and small automation projects.', 2200, 36],
                ['Front-End Development', 'HTML, CSS, JavaScript and responsive page layouts.', 2500, 40],
                ['MySQL Database Design', 'Tables, relationships, joins and writing practical SQL queries.', 1600, 24],
                ['Git and GitHub', 'Repositories, branches, commits and collaborating on team projects.', 900, 12],
            ];

            $courseIds = [];

            foreach ($courses as $index => [$title, $description, $price, $duration]) {
                $course = Course::updateOrCreate(
                    ['title' => $title],
                    [
                        'description' => $description,
                        'price' => $price,
                        'duration' => $duration,
                    ]
                );

                $course->created_at = now()->subDays(24 - ($index * 3))->setTime(11 + $index, 15);
                $course->updated_at = $course->created_at;
                $course->save();

                $courseIds[$title] = $course->id;
            }

            $students = [
                ['Mahmoud Samy', 'mahmoud.samy92@gmail.com', '01012345678', 'Laravel Web Development'],
                ['Nourhan Adel', 'nourhan.adel@hotmail.com', '01123456789', 'Laravel Web Development'],
                ['Karim Nabil', 'karim.nabil.dev@gmail.com', '01234567890', 'Laravel Web Development'],
                ['Salma Hassan', 'salma.hassan22@yahoo.com', '01512345678', 'Laravel Web Development'],
                ['Ahmed Mostafa', 'ahmed.mostafa88@gmail.com', '01098765432', 'PHP Fundamentals'],
                ['Mona Khaled', 'mona.khaled91@gmail.com', '01187654321', 'PHP Fundamentals'],
                ['Youssef Tarek', 'youssef.tarek77@outlook.com', '01276543210', 'PHP Fundamentals'],
                ['Heba Samir', 'heba.samir84@gmail.com', '01565432109', 'Python Programming'],
                ['Omar Farouk', 'omar.farouk96@gmail.com', '01054321098', 'Python Programming'],
                ['Dina Wael', 'dina.wael93@hotmail.com', '01143210987', 'Python Programming'],
                ['Mostafa Reda', 'mostafa.reda90@gmail.com', '01232109876', 'Front-End Development'],
                ['Aya Mahmoud', 'aya.mahmoud95@gmail.com', '01521098765', 'Front-End Development'],
                ['Khaled Ashraf', 'khaled.ashraf87@gmail.com', '01010987654', 'Front-End Development'],
                ['Rana Osama', 'rana.osama94@yahoo.com', '01109876543', 'MySQL Database Design'],
                ['Amr Hany', 'amr.hany89@gmail.com', '01298765432', 'MySQL Database Design'],
                ['Mariam Sameh', 'mariam.sameh98@gmail.com', '01587654321', 'MySQL Database Design'],
                ['Tamer Adel', 'tamer.adel85@gmail.com', '01076543219', 'Git and GitHub'],
                ['Farida Nasser', 'farida.nasser97@gmail.com', '01165432198', 'Git and GitHub'],
            ];

            foreach ($students as $index => [$name, $email, $phone, $courseTitle]) {
                $student = Student::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'phone' => $phone,
                        'course_id' => $courseIds[$courseTitle],
                    ]
                );

                $student->created_at = now()->subDays(18 - $index)->setTime(10 + ($index % 7), 5 + ($index % 40));
                $student->updated_at = $student->created_at;
                $student->save();
            }
        });
    }
}
