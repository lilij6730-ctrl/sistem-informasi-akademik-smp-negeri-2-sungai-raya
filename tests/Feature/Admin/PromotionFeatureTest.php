<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PromotionFeatureTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        // Create an admin and act as
        $this->admin = User::factory()->admin()->create();
        $this->actingAs($this->admin);
    }

    private function seedBasicData()
    {
        $y1 = AcademicYear::create(['year' => '2024/2025', 'semester' => 'Ganjil']);
        $y2 = AcademicYear::create(['year' => '2024/2025', 'semester' => 'Genap']);

        $c1 = Classroom::create(['academic_year_id' => $y1->id, 'name' => 'VII A']);
        $c2 = Classroom::create(['academic_year_id' => $y2->id, 'name' => 'VIII A']);

        // 3 students in source class
        $s1 = Student::factory()->create();
        $s2 = Student::factory()->create();
        $s3 = Student::factory()->create();

        // Attach to source class/year
        DB::table('classroom_student')->insert([
            ['academic_year_id' => $y1->id, 'classroom_id' => $c1->id, 'student_id' => $s1->id],
            ['academic_year_id' => $y1->id, 'classroom_id' => $c1->id, 'student_id' => $s2->id],
            ['academic_year_id' => $y1->id, 'classroom_id' => $c1->id, 'student_id' => $s3->id],
        ]);

        return compact('y1', 'y2', 'c1', 'c2', 's1', 's2', 's3');
    }

    public function test_validation_errors_shown_when_empty_submission(): void
    {
        $response = $this->from(route('admin.promotions.index'))
            ->post(route('admin.promotions.promote'), []);

        $response->assertRedirect(route('admin.promotions.index'));
        $response->assertSessionHasErrors([
            'from_academic_year_id',
            'from_classroom_id',
            'to_academic_year_id',
            'to_classroom_id'
        ]);
    }

    public function test_identical_source_and_target_rejected(): void
    {
        $y = AcademicYear::create(['year' => '2024/2025', 'semester' => 'Ganjil']);
        $c = Classroom::create(['academic_year_id' => $y->id, 'name' => 'VII A']);
        $student = Student::factory()->create();
        DB::table('classroom_student')->insert([
            'academic_year_id' => $y->id,
            'classroom_id' => $c->id,
            'student_id' => $student->id,
        ]);

        $response = $this->from(route('admin.promotions.index'))
            ->post(route('admin.promotions.promote'), [
                'from_academic_year_id' => $y->id,
                'from_classroom_id' => $c->id,
                'to_academic_year_id' => $y->id,
                'to_classroom_id' => $c->id,
            ]);

        $response->assertRedirect(route('admin.promotions.index'));
        $response->assertSessionHasErrors(['to_classroom_id']);
    }

    public function test_selective_promotion_promotes_only_selected_students(): void
    {
        $data = $this->seedBasicData();
        ['y1' => $y1, 'y2' => $y2, 'c1' => $c1, 'c2' => $c2, 's1' => $s1, 's2' => $s2, 's3' => $s3] = $data;

        $response = $this->post(route('admin.promotions.promote'), [
            'from_academic_year_id' => $y1->id,
            'from_classroom_id' => $c1->id,
            'to_academic_year_id' => $y2->id,
            'to_classroom_id' => $c2->id,
            'student_ids' => [$s1->id, $s2->id],
        ]);

        $response->assertRedirect(route('admin.promotions.index'));
        $this->assertDatabaseHas('classroom_student', [
            'academic_year_id' => $y2->id,
            'classroom_id' => $c2->id,
            'student_id' => $s1->id,
        ]);
        $this->assertDatabaseHas('classroom_student', [
            'academic_year_id' => $y2->id,
            'classroom_id' => $c2->id,
            'student_id' => $s2->id,
        ]);
        $this->assertDatabaseMissing('classroom_student', [
            'academic_year_id' => $y2->id,
            'classroom_id' => $c2->id,
            'student_id' => $s3->id,
        ]);
    }

    public function test_conflict_in_target_year_moves_student_and_removes_source(): void
    {
        $data = $this->seedBasicData();
        ['y1' => $y1, 'y2' => $y2, 'c1' => $c1, 'c2' => $c2, 's1' => $s1] = $data;

        // Pre-enroll s1 in target year to cause conflict
        DB::table('classroom_student')->insert([
            'academic_year_id' => $y2->id,
            'classroom_id' => $c2->id,
            'student_id' => $s1->id,
        ]);

        $response = $this->post(route('admin.promotions.promote'), [
            'from_academic_year_id' => $y1->id,
            'from_classroom_id' => $c1->id,
            'to_academic_year_id' => $y2->id,
            'to_classroom_id' => $c2->id,
            'student_ids' => [$s1->id],
        ]);

        $response->assertRedirect(route('admin.promotions.index'));
        // Ensure mapping remains in target year and is removed from source
        $this->assertDatabaseHas('classroom_student', [
            'academic_year_id' => $y2->id,
            'classroom_id' => $c2->id,
            'student_id' => $s1->id,
        ]);
        $this->assertDatabaseMissing('classroom_student', [
            'academic_year_id' => $y1->id,
            'classroom_id' => $c1->id,
            'student_id' => $s1->id,
        ]);
    }

    public function test_graduation_updates_status_to_alumni(): void
    {
        $y = AcademicYear::create(['year' => '2024/2025', 'semester' => 'Ganjil']);
        $c = Classroom::create(['academic_year_id' => $y->id, 'name' => 'IX A']);
        $s1 = Student::factory()->create(['status' => 'Aktif']);
        $s2 = Student::factory()->create(['status' => 'Aktif']);

        DB::table('classroom_student')->insert([
            ['academic_year_id' => $y->id, 'classroom_id' => $c->id, 'student_id' => $s1->id],
            ['academic_year_id' => $y->id, 'classroom_id' => $c->id, 'student_id' => $s2->id],
        ]);

        $response = $this->post(route('admin.promotions.graduate'), [
            'academic_year_id' => $y->id,
            'classroom_id' => $c->id,
            'student_ids' => [$s1->id, $s2->id],
        ]);

        $response->assertRedirect(route('admin.promotions.index'));
        $this->assertDatabaseHas('students', ['id' => $s1->id, 'status' => 'Alumni']);
        $this->assertDatabaseHas('students', ['id' => $s2->id, 'status' => 'Alumni']);

        // Ensure they are no longer attached to the class in that academic year
        $this->assertDatabaseMissing('classroom_student', [
            'academic_year_id' => $y->id,
            'classroom_id' => $c->id,
            'student_id' => $s1->id,
        ]);
        $this->assertDatabaseMissing('classroom_student', [
            'academic_year_id' => $y->id,
            'classroom_id' => $c->id,
            'student_id' => $s2->id,
        ]);
    }
}
