<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateMyProfileRequest;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MyProfileController extends Controller
{
    public function index(): RedirectResponse|View
    {
        $employee = auth()->user()->employee;

        if (! $employee) {
            return view('my-profile.empty');
        }

        return redirect()->route('my-profile.show', $employee);
    }

    public function show(Employee $employee): View
    {
        $this->authorize('view', $employee);

        $employee->load(['user', 'department', 'position']);

        return view('my-profile.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        $this->authorize('updateSelf', $employee);

        $employee->load(['user', 'department', 'position']);

        return view('my-profile.edit', compact('employee'));
    }

    public function update(UpdateMyProfileRequest $request, Employee $employee): RedirectResponse
    {
        $this->authorize('updateSelf', $employee);

        $validated = $request->validated();
        $oldPhoto = $employee->photo;
        $newPhotoPath = null;

        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')->store('employees/photos', 'public');
        }

        $employee->update([
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'photo' => $newPhotoPath ?? $employee->photo,
        ]);

        if ($newPhotoPath && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('my-profile.show', $employee)
            ->with('success', 'Profil pribadi Anda berhasil diperbarui.');
    }
}
