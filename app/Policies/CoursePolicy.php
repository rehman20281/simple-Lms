<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function update(User $user, Course $course)
    {
        return $user->isInstructor() && $user->id === $course->instructor_id;
    }

    public function delete(User $user, Course $course)
    {
        return $user->isInstructor() && $user->id === $course->instructor_id;
    }
}