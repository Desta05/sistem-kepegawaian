<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Master Departemen
        $hrDept = Department::create(['code' => 'HRD', 'name' => 'Human Resources & General Affairs']);
        $itDept = Department::create(['code' => 'IT', 'name' => 'Teknologi Informasi']);
        $finDept = Department::create(['code' => 'FIN', 'name' => 'Keuangan & Akuntansi']);
        $opsDept = Department::create(['code' => 'OPS', 'name' => 'Operasional']);

        // Master Jabatan
        $hrManagerPos = Position::create(['name' => 'HR Manager']);
        $deptManagerPos = Position::create(['name' => 'Manajer Departemen']);
        $staffItPos = Position::create(['name' => 'Software Engineer']);
        $staffFinPos = Position::create(['name' => 'Staf Keuangan']);
        $staffOpsPos = Position::create(['name' => 'Staf Operasional']);

        // 1. Akun Demo HR
        $hrUser = User::create([
            'name' => 'Rina Kartika (HR)',
            'email' => 'hr@kantor.com',
            'role' => 'hr',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        Employee::create([
            'user_id' => $hrUser->id,
            'department_id' => $hrDept->id,
            'position_id' => $hrManagerPos->id,
            'nip' => 'EMP-2024-001',
            'phone' => '081234567890',
            'address' => 'Jl. Sudirman No. 10, Jakarta Pusat',
            'join_date' => '2022-01-10',
        ]);

        // 2. Akun Demo Manajer
        $managerUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'manajer@kantor.com',
            'role' => 'manager',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        Employee::create([
            'user_id' => $managerUser->id,
            'department_id' => $itDept->id,
            'position_id' => $deptManagerPos->id,
            'nip' => 'EMP-2024-002',
            'phone' => '081298765432',
            'address' => 'Jl. Gatot Subroto No. 25, Jakarta Selatan',
            'join_date' => '2022-06-15',
        ]);

        // 3. Akun Demo Pegawai
        $employeeUser = User::create([
            'name' => 'Desta Mufrianto',
            'email' => 'pegawai@kantor.com',
            'role' => 'employee',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        Employee::create([
            'user_id' => $employeeUser->id,
            'department_id' => $itDept->id,
            'position_id' => $staffItPos->id,
            'nip' => 'EMP-2024-003',
            'phone' => '081355667788',
            'address' => 'Jl. Merdeka No. 88, Bandung',
            'join_date' => '2023-03-01',
        ]);

        // Contoh Pegawai Tambahan
        $extraEmployees = [
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti@kantor.com',
                'role' => 'employee',
                'department_id' => $finDept->id,
                'position_id' => $staffFinPos->id,
                'nip' => 'EMP-2024-004',
                'phone' => '085611223344',
                'address' => 'Jl. Diponegoro No. 14, Surabaya',
                'join_date' => '2023-08-20',
            ],
            [
                'name' => 'Andi Wijaya',
                'email' => 'andi@kantor.com',
                'role' => 'employee',
                'department_id' => $opsDept->id,
                'position_id' => $staffOpsPos->id,
                'nip' => 'EMP-2024-005',
                'phone' => '087744556677',
                'address' => 'Jl. Ahmad Yani No. 5, Semarang',
                'join_date' => '2024-02-01',
            ],
        ];

        foreach ($extraEmployees as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);

            Employee::create([
                'user_id' => $user->id,
                'department_id' => $data['department_id'],
                'position_id' => $data['position_id'],
                'nip' => $data['nip'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'join_date' => $data['join_date'],
            ]);
        }

        $this->call(EvaluationSeeder::class);
    }
}
