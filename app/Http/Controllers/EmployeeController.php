<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Employee::class);

        $search = $request->string('search')->trim()->toString();
        $departmentId = $request->integer('department_id');

        $employees = Employee::with(['user', 'department', 'position'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nip', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($departmentId > 0, fn ($query) => $query->where('department_id', $departmentId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments', 'search', 'departmentId'));
    }

    public function create(): View
    {
        $this->authorize('create', Employee::class);

        $departments = Department::orderBy('name')->get();
        $positions = Position::orderBy('name')->get();

        return view('employees.create', compact('departments', 'positions'));
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $this->authorize('create', Employee::class);

        $validated = $request->validated();
        $photoPath = null;
        $skPath = null;

        try {
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('employees/photos', 'public');
            }

            if ($request->hasFile('sk_file')) {
                $skPath = $request->file('sk_file')->store('employees/sk', 'public');
            }

            DB::transaction(function () use ($validated, $photoPath, $skPath) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'role' => $validated['role'],
                    'password' => Hash::make($validated['password']),
                    'email_verified_at' => now(),
                ]);

                Employee::create([
                    'user_id' => $user->id,
                    'department_id' => $validated['department_id'],
                    'position_id' => $validated['position_id'],
                    'nip' => $validated['nip'],
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'join_date' => $validated['join_date'],
                    'photo' => $photoPath,
                    'sk_file' => $skPath,
                ]);
            });
        } catch (Throwable $e) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            if ($skPath) {
                Storage::disk('public')->delete($skPath);
            }

            throw $e;
        }

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data pegawai dan akun berhasil ditambahkan.');
    }

    public function show(Employee $employee): View
    {
        $this->authorize('view', $employee);

        $employee->load(['user', 'department', 'position']);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        $this->authorize('update', $employee);

        $employee->load(['user', 'department', 'position']);
        $departments = Department::orderBy('name')->get();
        $positions = Position::orderBy('name')->get();

        return view('employees.edit', compact('employee', 'departments', 'positions'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $this->authorize('update', $employee);

        $validated = $request->validated();
        $oldPhoto = $employee->photo;
        $oldSkFile = $employee->sk_file;
        $newPhotoPath = null;
        $newSkPath = null;

        try {
            if ($request->hasFile('photo')) {
                $newPhotoPath = $request->file('photo')->store('employees/photos', 'public');
            }

            if ($request->hasFile('sk_file')) {
                $newSkPath = $request->file('sk_file')->store('employees/sk', 'public');
            }

            DB::transaction(function () use ($employee, $validated, $newPhotoPath, $newSkPath) {
                $userData = [
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'role' => $validated['role'],
                ];

                if (! empty($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }

                $employee->user->update($userData);

                $employee->update([
                    'department_id' => $validated['department_id'],
                    'position_id' => $validated['position_id'],
                    'nip' => $validated['nip'],
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'join_date' => $validated['join_date'],
                    'photo' => $newPhotoPath ?? $employee->photo,
                    'sk_file' => $newSkPath ?? $employee->sk_file,
                ]);
            });
        } catch (Throwable $e) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }
            if ($newSkPath) {
                Storage::disk('public')->delete($newSkPath);
            }

            throw $e;
        }

        if ($newPhotoPath && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }
        if ($newSkPath && $oldSkFile) {
            Storage::disk('public')->delete($oldSkFile);
        }

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $this->authorize('delete', $employee);

        if ($employee->user_id === auth()->id()) {
            return redirect()
                ->route('employees.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $photo = $employee->photo;
        $skFile = $employee->sk_file;

        DB::transaction(function () use ($employee) {
            $employee->user->delete();
        });

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }
        if ($skFile) {
            Storage::disk('public')->delete($skFile);
        }

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data pegawai dan akun terkait berhasil dihapus.');
    }
}
