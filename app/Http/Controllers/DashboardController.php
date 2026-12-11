<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();

        if ($user->isHr()) {
            $stats = [
                'employees' => Employee::count(),
                'departments' => Department::count(),
                'positions' => Position::count(),
            ];

            $departments = Department::withCount('employees')
                ->orderByDesc('employees_count')
                ->take(4)
                ->get();

            $recentEmployees = Employee::with(['user', 'department', 'position'])
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard', compact('stats', 'departments', 'recentEmployees'));
        }

        $employee = $user->employee()
            ->with(['department', 'position'])
            ->first();

        return view('dashboard', compact('employee'));
    }
}
