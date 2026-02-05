<?php

namespace App\Policies;

use App\Models\Exam;
use App\Models\User;

class ExamPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage exams');
    }

    public function view(User $user, Exam $exam): bool
    {
        return $user->can('manage exams');
    }

    public function create(User $user): bool
    {
        return $user->can('manage exams');
    }

    public function update(User $user, Exam $exam): bool
    {
        return $user->can('manage exams');
    }

    public function delete(User $user, Exam $exam): bool
    {
        return $user->can('manage exams');
    }
}
