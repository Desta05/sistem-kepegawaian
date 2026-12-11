<?php

namespace App\Policies;

use App\Models\PerformanceEvaluation;
use App\Models\User;

class PerformanceEvaluationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isHr() || $user->isManager() || $user->isEmployee();
    }

    public function view(User $user, PerformanceEvaluation $evaluation): bool
    {
        if ($user->isHr()) {
            return true;
        }

        if ($user->isManager()) {
            $managerDepartmentId = $user->employee?->department_id;
            $evaluationDepartmentId = $evaluation->employee?->department_id;

            return $managerDepartmentId !== null
                && $evaluationDepartmentId !== null
                && $managerDepartmentId === $evaluationDepartmentId;
        }

        if ($user->isEmployee()) {
            return $user->employee !== null
                && $evaluation->employee_id === $user->employee->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isEmployee() && $user->employee !== null;
    }

    public function update(User $user, PerformanceEvaluation $evaluation): bool
    {
        return $user->isEmployee()
            && $user->employee !== null
            && $evaluation->employee_id === $user->employee->id
            && $evaluation->status === PerformanceEvaluation::STATUS_REVISION;
    }

    public function review(User $user, PerformanceEvaluation $evaluation): bool
    {
        if (! $user->isManager() || $user->employee === null) {
            return false;
        }

        $sameDepartment = $evaluation->employee?->department_id === $user->employee->department_id;
        $notSelf = $evaluation->employee_id !== $user->employee->id;
        $reviewableStatus = in_array($evaluation->status, [
            PerformanceEvaluation::STATUS_SUBMITTED,
            PerformanceEvaluation::STATUS_REVIEWED,
        ], true);

        return $sameDepartment && $notSelf && $reviewableStatus;
    }

    public function verify(User $user, PerformanceEvaluation $evaluation): bool
    {
        return $user->isHr()
            && $evaluation->status === PerformanceEvaluation::STATUS_REVIEWED;
    }

    public function delete(User $user, PerformanceEvaluation $evaluation): bool
    {
        return $user->isHr();
    }

    public function restore(User $user, PerformanceEvaluation $evaluation): bool
    {
        return $user->isHr();
    }

    public function viewReport(User $user): bool
    {
        return $user->isHr() || $user->isManager();
    }
}
