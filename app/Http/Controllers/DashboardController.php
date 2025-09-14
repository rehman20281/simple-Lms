<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_instructors' => User::where('role', 'instructor')->count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_courses' => Course::count(),
            'active_courses' => Course::where('status', 'approved')->count(),
            'pending_courses' => Course::where('status', 'pending')->count(),
            'total_enrollments' => Enrollment::count(),
        ];

        $pending_courses = Course::where('status', 'pending')->with('instructor')->get();
        $approved_courses = Course::where('status', 'approved')->with('instructor')->get();
        $all_courses = Course::with('instructor')->get();

        return view('admin.dashboard', compact('stats', 'pending_courses', 'approved_courses', 'all_courses'));
    }

    public function instructorDashboard()
    {
        $instructor = auth()->user();
        $courses = $instructor->courses()->withCount('enrollments')->get();
        
        $stats = [
            'total_courses' => $courses->count(),
            'total_students' => $courses->sum('enrollments_count'),
            'approved_courses' => $courses->where('status', 'approved')->count(),
            'pending_courses' => $courses->where('status', 'pending')->count(),
        ];

        return view('instructor.dashboard', compact('stats', 'courses'));
    }

    public function studentDashboard()
    {
        $student = auth()->user();
        $enrollments = $student->enrollments()->with('course')->get();
        $certificates = $student->certificates()->with('course')->get();

        return view('student.dashboard', compact('enrollments', 'certificates'));
    }
}