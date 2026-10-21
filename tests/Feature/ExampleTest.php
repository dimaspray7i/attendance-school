<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_admin_routes_render_without_errors(): void
    {
        $admin = \App\Models\User::where('role', 'admin')->first();
        if (!$admin) {
            $this->markTestSkipped('No admin user found');
        }

        $student = \App\Models\Student::first();
        $class = \App\Models\SchoolClass::first();

        // 1. Dashboard
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);

        // 2. Student Module
        $this->actingAs($admin)->get(route('admin.students.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.students.create'))->assertStatus(200);
        if ($student) {
            $this->actingAs($admin)->get(route('admin.students.show', $student->id))->assertStatus(200);
            $this->actingAs($admin)->get(route('admin.students.edit', $student->id))->assertStatus(200);
            $this->actingAs($admin)->get(route('admin.students.face-enrollment', $student->id))->assertStatus(200);
        }

        // 3. Class Module
        $this->actingAs($admin)->get(route('admin.classes.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.classes.create'))->assertStatus(200);
        if ($class) {
            $this->actingAs($admin)->get(route('admin.classes.show', $class->id))->assertStatus(200);
            $this->actingAs($admin)->get(route('admin.classes.edit', $class->id))->assertStatus(200);
        }

        // 4. Other Core Admin Modules
        $this->actingAs($admin)->get(route('admin.teachers.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.parents.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.attendances.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.attendance-sessions.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.attendance.camera'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.face-profiles.index'))->assertStatus(200);
        $faceProfile = \App\Models\FaceProfile::first();
        if ($faceProfile) {
            $this->actingAs($admin)->get(route('admin.face-profiles.show', $faceProfile->id))->assertStatus(200);
        }
    }

    public function test_student_and_parent_portals(): void
    {
        $siswaUser = \App\Models\User::where('role', 'siswa')->first();
        if ($siswaUser) {
            $this->actingAs($siswaUser)->get(route('siswa.dashboard'))->assertStatus(200);
            $this->actingAs($siswaUser)->get(route('siswa.attendance.history'))->assertStatus(200);
            $this->actingAs($siswaUser)->get(route('siswa.face-enrollment.index'))->assertStatus(200);
            $this->actingAs($siswaUser)->get(route('siswa.face-enrollment.capture'))->assertStatus(200);
        }

        $parentUser = \App\Models\User::where('role', 'orang_tua')->first();
        if ($parentUser) {
            $this->actingAs($parentUser)->get(route('orangtua.dashboard'))->assertStatus(200);
            $this->actingAs($parentUser)->get(route('orangtua.attendance.index'))->assertStatus(200);
            $this->actingAs($parentUser)->get(route('orangtua.requests.index'))->assertStatus(200);
            $this->actingAs($parentUser)->get(route('orangtua.requests.create'))->assertStatus(200);
        }
    }

    public function test_student_crud_lifecycle(): void
    {
        $admin = \App\Models\User::where('role', 'admin')->first();
        $class = \App\Models\SchoolClass::first();
        $academicYear = \App\Models\AcademicYear::first();

        if (!$admin || !$class || !$academicYear) {
            $this->markTestSkipped('Required master data missing');
        }

        $nis = 'TEST' . time();
        $email = 'teststudent' . time() . '@school.test';

        // 1. Store
        $response = $this->actingAs($admin)->post(route('admin.students.store'), [
            'nis' => $nis,
            'nisn' => '00' . rand(1000000, 9999999),
            'full_name' => 'Automated Test Student',
            'nickname' => 'Tester',
            'gender' => 'L',
            'birth_date' => '2008-05-15',
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'address' => 'Jl. Test No. 123',
            'phone' => '08123456789',
            'email' => $email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.students.index'));
        $this->assertDatabaseHas('students', ['nis' => $nis]);

        $student = \App\Models\Student::where('nis', $nis)->first();
        $this->assertNotNull($student);

        // 2. Update
        $updateResponse = $this->actingAs($admin)->put(route('admin.students.update', $student->id), [
            'nis' => $nis,
            'nisn' => $student->nisn,
            'full_name' => 'Updated Test Student',
            'nickname' => 'UpdatedNick',
            'gender' => 'L',
            'birth_date' => '2008-05-15',
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'address' => 'Jl. Updated No. 456',
            'phone' => '08123456789',
            'status' => 'active',
        ]);

        $updateResponse->assertRedirect(route('admin.students.index'));
        $this->assertDatabaseHas('students', ['id' => $student->id, 'full_name' => 'Updated Test Student']);

        // 3. Delete
        $deleteResponse = $this->actingAs($admin)->delete(route('admin.students.destroy', $student->id));
        $deleteResponse->assertRedirect(route('admin.students.index'));
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_class_crud_lifecycle(): void
    {
        $admin = \App\Models\User::where('role', 'admin')->first();
        $major = \App\Models\Major::first();

        if (!$admin || !$major) {
            $this->markTestSkipped('Admin or major not found');
        }

        $code = 'TEST' . rand(100, 999);

        // 1. Create Class
        $response = $this->actingAs($admin)->post(route('admin.classes.store'), [
            'name' => 'Kelas Test ' . $code,
            'code' => $code,
            'major_id' => $major->id,
            'grade' => 10,
            'description' => 'Test class description',
        ]);

        $response->assertRedirect(route('admin.classes.index'));
        $this->assertDatabaseHas('classes', ['code' => $code]);

        $class = \App\Models\SchoolClass::where('code', $code)->first();
        $this->assertNotNull($class);

        // 2. Update Class
        $updateResponse = $this->actingAs($admin)->put(route('admin.classes.update', $class->id), [
            'name' => 'Kelas Test Updated ' . $code,
            'code' => $code,
            'major_id' => $major->id,
            'grade' => 11,
            'description' => 'Updated class description',
        ]);

        $updateResponse->assertRedirect(route('admin.classes.index'));
        $this->assertDatabaseHas('classes', ['id' => $class->id, 'name' => 'Kelas Test Updated ' . $code, 'grade' => 11]);

        // 3. Delete Class
        $deleteResponse = $this->actingAs($admin)->delete(route('admin.classes.destroy', $class->id));
        $deleteResponse->assertRedirect(route('admin.classes.index'));
        $this->assertDatabaseMissing('classes', ['id' => $class->id]);
    }

    public function test_admin_face_enrollment_stores_and_auto_approves(): void
    {
        $admin = \App\Models\User::where('role', 'admin')->first();
        $student = \App\Models\Student::first();

        if (!$admin || !$student) {
            $this->markTestSkipped('Admin or student not found');
        }

        $fakeImage = \Illuminate\Http\UploadedFile::fake()->image('front.jpg', 640, 480);

        $response = $this->actingAs($admin)->post(route('admin.students.face-enrollment.store', $student->id), [
            'samples' => [
                [
                    'type' => 'front',
                    'image' => $fakeImage,
                ]
            ]
        ]);

        $response->assertRedirect(route('admin.students.show', $student->id));

        $student->refresh();
        $this->assertNotNull($student->faceProfile);
        $this->assertEquals('approved', $student->faceProfile->status);
        $this->assertGreaterThanOrEqual(1, $student->faceProfile->sample_count);
    }

    public function test_mass_data_import_flow(): void
    {
        $admin = \App\Models\User::where('role', 'admin')->first();
        if (!$admin) {
            $this->markTestSkipped('No admin user found');
        }

        // 1. Template download
        $templateResponse = $this->actingAs($admin)->get(route('admin.import.template'));
        $templateResponse->assertStatus(200);
        $templateResponse->assertHeader('Content-Disposition', 'attachment; filename="template_import_siswa_ortu.csv"');

        // 2. Preview upload
        $service = app(\App\Services\DataImportService::class);
        $csvContent = $service->generateCsvTemplate();
        $uploadedFile = \Illuminate\Http\UploadedFile::fake()->createWithContent('students.csv', $csvContent);

        $previewResponse = $this->actingAs($admin)->post(route('admin.import.preview'), [
            'file' => $uploadedFile,
        ]);
        $previewResponse->assertStatus(200);
        $previewResponse->assertViewHas('result');
        $previewResponse->assertViewHas('previewToken');

        $result = $previewResponse->viewData('result');
        $this->assertTrue($result['success']);
        $this->assertGreaterThanOrEqual(2, $result['valid_count']);

        // 3. Execution
        $previewToken = $previewResponse->viewData('previewToken');
        $execResponse = $this->actingAs($admin)->post(route('admin.import.execute'), [
            'preview_token' => $previewToken,
            'skip_errors' => true,
        ]);

        $execResponse->assertRedirect(route('admin.students.index'));
        $execResponse->assertSessionHas('success');

        // Verify Student and Parent Users created
        $student1001 = \App\Models\Student::with(['user', 'parents.user'])->where('nis', '1001')->first();
        $this->assertNotNull($student1001);
        $this->assertEquals('siswa', $student1001->user->role);
        $this->assertNotEmpty($student1001->parents);
        $this->assertEquals('orang_tua', $student1001->parents->first()->user->role);

        // Clean up imported test students
        \App\Models\Student::whereIn('nis', ['1001', '1002'])->each(function ($st) {
            $st->parents()->detach();
            $user = $st->user;
            $st->forceDelete();
            $user?->delete();
        });
        \App\Models\User::whereIn('email', ['santoso.wibowo@gmail.com', 'aminah.subekti@gmail.com'])->each(function ($u) {
            $u->parentProfile?->delete();
            $u->delete();
        });
    }

    public function test_ai_attendance_analytics_and_dashboard_integration(): void
    {
        $admin = \App\Models\User::where('role', 'admin')->first();
        if (!$admin) {
            $this->markTestSkipped('No admin user found');
        }

        $analytics = app(\App\Services\AttendanceAnalyticsService::class);
        $insights = $analytics->getSmartActionableInsights();

        $this->assertIsArray($insights);
        $this->assertArrayHasKey('insights', $insights);
        $this->assertArrayHasKey('anomalies', $insights);
        $this->assertArrayHasKey('chronic_late', $insights);
        $this->assertArrayHasKey('peak_traffic', $insights);
        $this->assertArrayHasKey('early_warnings', $insights);

        // Dashboard includes AI insights
        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertViewHas('aiInsights');
    }
}



