<?php
namespace Tests\Feature;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class TrainingCenterTest extends TestCase {
    use RefreshDatabase;
    public function test_dashboard_shows_totals(): void {
        $course = Course::factory()->create();
        Student::factory()->count(2)->create(['course_id'=>$course->id]);
        $this->get(route('dashboard'))->assertOk()->assertSee('Total Courses')->assertSee('Total Students')->assertSee('2');
    }
    public function test_course_crud_and_students_count(): void {
        $this->post(route('courses.store'), ['title'=>'Laravel','description'=>'MVC','price'=>500,'duration'=>20])->assertRedirect(route('courses.index'))->assertSessionHas('success');
        $course = Course::firstOrFail();
        Student::factory()->create(['course_id'=>$course->id]);
        $this->get(route('courses.index'))->assertOk()->assertSee('Laravel')->assertSee('1');
        $this->get(route('courses.show',$course))->assertOk()->assertSee('Registered Students');
        $this->put(route('courses.update',$course), ['title'=>'Laravel Pro','description'=>'Advanced','price'=>600,'duration'=>30])->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses',['id'=>$course->id,'title'=>'Laravel Pro']);
    }
    public function test_course_validation_and_delete_block(): void {
        $this->post(route('courses.store'), ['title'=>'','price'=>-1,'duration'=>0])->assertSessionHasErrors(['title','price','duration']);
        $course = Course::factory()->create();
        Student::factory()->create(['course_id'=>$course->id]);
        $this->from(route('courses.index'))->delete(route('courses.destroy',$course))->assertRedirect(route('courses.index'))->assertSessionHas('error');
        $this->assertDatabaseHas('courses',['id'=>$course->id]);
        Student::query()->delete();
        $this->delete(route('courses.destroy',$course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses',['id'=>$course->id]);
    }
    public function test_student_crud_unique_email_and_course_dropdown(): void {
        $course = Course::factory()->create(['title'=>'PHP']);
        $other = Course::factory()->create(['title'=>'Python']);
        $this->get(route('students.create'))->assertOk()->assertSee('PHP')->assertSee('Python');
        $this->post(route('students.store'), ['name'=>'Ahmed','email'=>'ahmed@example.com','phone'=>'0100','course_id'=>$course->id])->assertRedirect(route('students.index'));
        $student = Student::firstOrFail();
        $this->post(route('students.store'), ['name'=>'Copy','email'=>'ahmed@example.com','course_id'=>$course->id])->assertSessionHasErrors('email');
        $this->put(route('students.update',$student), ['name'=>'Ahmed Updated','email'=>'ahmed@example.com','phone'=>'','course_id'=>$other->id])->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students',['id'=>$student->id,'name'=>'Ahmed Updated','course_id'=>$other->id,'phone'=>null]);
        $this->delete(route('students.destroy',$student))->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students',['id'=>$student->id]);
    }
    public function test_student_validation_search_filter_and_pagination(): void {
        $php = Course::factory()->create(['title'=>'PHP']);
        $laravel = Course::factory()->create(['title'=>'Laravel']);
        $this->post(route('students.store'), ['name'=>'','email'=>'bad','course_id'=>999])->assertSessionHasErrors(['name','email','course_id']);
        Student::factory()->create(['name'=>'Ahmed Search','email'=>'ahmed-search@example.com','course_id'=>$php->id]);
        Student::factory()->count(11)->create(['course_id'=>$laravel->id]);
        $this->get(route('students.index',['search'=>'Ahmed']))->assertOk()->assertSee('Ahmed Search');
        $this->get(route('students.index',['course_id'=>$php->id]))->assertOk()->assertSee('Ahmed Search')->assertDontSee('page=2');
        $response = $this->get(route('students.index'));
        $response->assertOk();
        $this->assertCount(10, $response->viewData('students')->items());
        $this->get(route('students.index',['page'=>2]))->assertOk();
    }
}
