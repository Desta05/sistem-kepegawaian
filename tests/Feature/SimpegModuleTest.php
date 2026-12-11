<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SimpegModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_access_dashboard_and_master_crud(): void
    {
        $this->seed();

        $hr = User::where('email', 'hr@kantor.com')->firstOrFail();

        $this->actingAs($hr)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total Pegawai')
            ->assertSee('Total Departemen')
            ->assertSee('Total Jabatan');

        $this->actingAs($hr)->get(route('departments.index'))->assertOk();
        $this->actingAs($hr)->get(route('positions.index'))->assertOk();
        $this->actingAs($hr)->get(route('employees.index'))->assertOk();

        // Create Department
        $this->actingAs($hr)->post(route('departments.store'), [
            'code' => 'MKT',
            'name' => 'Marketing',
        ])->assertRedirect(route('departments.index'));

        $this->assertDatabaseHas('departments', ['code' => 'MKT', 'name' => 'Marketing']);

        // Create Position
        $this->actingAs($hr)->post(route('positions.store'), [
            'name' => 'Digital Marketer',
        ])->assertRedirect(route('positions.index'));

        $this->assertDatabaseHas('positions', ['name' => 'Digital Marketer']);
    }

    public function test_hr_can_create_employee_with_transaction_and_file_uploads(): void
    {
        $this->seed();
        Storage::fake('public');

        $hr = User::where('email', 'hr@kantor.com')->firstOrFail();
        $dept = Department::firstOrFail();
        $pos = Position::firstOrFail();

        $response = $this->actingAs($hr)->post(route('employees.store'), [
            'name' => 'Pegawai Baru',
            'email' => 'baru@kantor.com',
            'role' => 'employee',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'nip' => 'EMP-2026-999',
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'phone' => '081234567899',
            'address' => 'Jl. Baru No. 1',
            'join_date' => '2026-01-15',
            'photo' => UploadedFile::fake()->create('avatar.jpg', 100, 'image/jpeg'),
            'sk_file' => UploadedFile::fake()->create('sk.pdf', 200, 'application/pdf'),
        ]);

        $response->assertRedirect(route('employees.index'));
        $this->assertDatabaseHas('users', ['email' => 'baru@kantor.com', 'role' => 'employee']);
        $this->assertDatabaseHas('employees', ['nip' => 'EMP-2026-999']);

        $employee = Employee::where('nip', 'EMP-2026-999')->firstOrFail();
        Storage::disk('public')->assertExists($employee->photo);
        Storage::disk('public')->assertExists($employee->sk_file);
    }

    public function test_non_hr_cannot_access_hr_routes(): void
    {
        $this->seed();

        $employeeUser = User::where('email', 'pegawai@kantor.com')->firstOrFail();
        $managerUser = User::where('email', 'manajer@kantor.com')->firstOrFail();

        foreach ([$employeeUser, $managerUser] as $user) {
            $this->actingAs($user)->get(route('departments.index'))->assertForbidden();
            $this->actingAs($user)->get(route('positions.index'))->assertForbidden();
            $this->actingAs($user)->get(route('employees.index'))->assertForbidden();
        }
    }

    public function test_employee_and_manager_can_update_own_profile_but_not_others(): void
    {
        $this->seed();

        $employeeUser = User::where('email', 'pegawai@kantor.com')->firstOrFail();
        $managerUser = User::where('email', 'manajer@kantor.com')->firstOrFail();

        $myEmployee = $employeeUser->employee;
        $otherEmployee = $managerUser->employee;

        // Can view dashboard & own profile
        $this->actingAs($employeeUser)->get(route('dashboard'))->assertOk()->assertSee($myEmployee->nip);
        $this->actingAs($employeeUser)->get(route('my-profile.show', $myEmployee))->assertOk();
        $this->actingAs($employeeUser)->get(route('my-profile.edit', $myEmployee))->assertOk();

        // Can update own profile
        $this->actingAs($employeeUser)->put(route('my-profile.update', $myEmployee), [
            'phone' => '081999888777',
            'address' => 'Jl. Updated No. 99',
        ])->assertRedirect(route('my-profile.show', $myEmployee));

        $this->assertDatabaseHas('employees', [
            'id' => $myEmployee->id,
            'phone' => '081999888777',
            'address' => 'Jl. Updated No. 99',
        ]);

        // Cannot view or edit another employee's profile via URL ID manipulation (EmployeePolicy)
        $this->actingAs($employeeUser)->get(route('my-profile.show', $otherEmployee))->assertForbidden();
        $this->actingAs($employeeUser)->get(route('my-profile.edit', $otherEmployee))->assertForbidden();
        $this->actingAs($employeeUser)->put(route('my-profile.update', $otherEmployee), [
            'phone' => '081000000000',
            'address' => 'Hacked',
        ])->assertForbidden();
    }
}
