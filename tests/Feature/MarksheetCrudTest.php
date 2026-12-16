<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MarksheetCrudTest extends TestCase
{
    use DatabaseTransactions;

    public function test_seeded_counts_match_requirements(): void
    {
        $this->assertSame(20, Student::count());
        $this->assertSame(8, Subject::where('is_active', true)->count());
        $this->assertDatabaseHas('users', [
            'email' => 'admin@school.test',
            'is_admin' => true,
        ]);
    }

    public function test_public_home_and_roll_number_lookup(): void
    {
        $this->get('/')->assertOk()->assertSee('Class 10th Examination Result Portal');

        $this->post(route('marksheet.search'), ['roll_number' => '1001'])
            ->assertRedirect(route('marksheet.show', '1001'));

        $this->get(route('marksheet.show', '1001'))
            ->assertOk()
            ->assertSee('Aarav Sharma')
            ->assertSee('Mathematics')
            ->assertSee('PASS');

        // Student 1011 has 28 in Mathematics -> FAIL
        $this->get(route('marksheet.show', '1011'))
            ->assertOk()
            ->assertSee('Kabir Joshi')
            ->assertSee('FAIL');

        $this->post(route('marksheet.search'), ['roll_number' => '9999'])
            ->assertSessionHasErrors('roll_number');
    }

    public function test_public_results_directory_renders(): void
    {
        $this->get(route('results.index'))
            ->assertOk()
            ->assertSee('Ananya Iyer')
            ->assertSee('1002');
    }

    public function test_admin_routes_require_admin_authentication(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $regularUser = User::factory()->create(['is_admin' => false]);
        $this->actingAs($regularUser)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $this->post(route('admin.login.submit'), [
            'email' => 'admin@school.test',
            'password' => 'Admin@123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Class 10 Marksheet Dashboard');
    }

    public function test_admin_student_crud_operations(): void
    {
        $admin = User::where('email', 'admin@school.test')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.students.store'), [
                'roll_number' => '1099',
                'name' => 'Raghav Kulkarni',
                'father_name' => 'Mohan Kulkarni',
                'mother_name' => 'Asha Kulkarni',
                'dob' => '2011-05-15',
                'gender' => 'Male',
                'class_name' => '10th',
                'section' => 'C',
                'status' => 'active',
            ])
            ->assertRedirect();

        $student = Student::where('roll_number', '1099')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.students.update', $student), [
                'roll_number' => '1099',
                'name' => 'Raghav M. Kulkarni',
                'father_name' => 'Mohan Kulkarni',
                'mother_name' => 'Asha Kulkarni',
                'dob' => '2011-05-15',
                'gender' => 'Male',
                'class_name' => '10th',
                'section' => 'A',
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Raghav M. Kulkarni',
            'section' => 'A',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.students.destroy', $student))
            ->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_admin_subject_crud_and_marks_update(): void
    {
        $admin = User::where('email', 'admin@school.test')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.subjects.store'), [
                'code' => 'ART109',
                'name' => 'Fine Arts',
                'max_marks' => 100,
                'passing_marks' => 33,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.subjects.index'));

        $subject = Subject::where('code', 'ART109')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.subjects.update', $subject), [
                'code' => 'ART109',
                'name' => 'Drawing & Fine Arts',
                'max_marks' => 100,
                'passing_marks' => 35,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.subjects.index'));

        $this->assertDatabaseHas('subjects', [
            'id' => $subject->id,
            'name' => 'Drawing & Fine Arts',
            'passing_marks' => 35,
        ]);

        // Update marks for student 1011 so they pass Mathematics (previously 28)
        $student1011 = Student::where('roll_number', '1011')->firstOrFail();
        $subjects = Subject::where('is_active', true)->get();
        $marksPayload = [];
        foreach ($subjects as $subj) {
            $marksPayload[$subj->id] = 75;
        }

        $this->actingAs($admin)
            ->put(route('admin.marks.update', $student1011), ['marks' => $marksPayload])
            ->assertRedirect(route('admin.marks.edit', $student1011));

        $this->get(route('marksheet.show', '1011'))
            ->assertOk()
            ->assertSee('PASS');

        $this->actingAs($admin)
            ->delete(route('admin.subjects.destroy', $subject))
            ->assertRedirect(route('admin.subjects.index'));

        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
    }
}
