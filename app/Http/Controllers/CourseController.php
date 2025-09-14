<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CourseController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $courses = Course::where('status', 'approved')->with('instructor')->get();
        return view('courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $course->load(['lessons', 'instructor', 'quizzes']);
        $enrolled = auth()->check() && 
                   Enrollment::where('course_id', $course->id)
                            ->where('student_id', auth()->id())
                            ->exists();
        
        return view('courses.show', compact('course', 'enrolled'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'instructor_id' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route('instructor.dashboard')->with('success', 'Course created successfully!');
    }

    public function edit(Course $course)
    {
        $this->authorize('update', $course);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        $course->update($request->only(['title', 'description', 'price']));

        return redirect()->route('instructor.dashboard')->with('success', 'Course updated successfully!');
    }

    public function approve(Course $course)
    {
        $course->update(['status' => 'approved']);
        return back()->with('success', 'Course approved successfully!');
    }

    public function reject(Course $course)
    {
        $course->update(['status' => 'rejected']);
        return back()->with('success', 'Course rejected successfully!');
    }

    public function changeStatus(Request $request, Course $course)
    {
        $request->validate([
            'status' => 'required|in:draft,pending,approved,rejected'
        ]);

        $course->update(['status' => $request->status]);
        return back()->with('success', 'Course status updated successfully!');
    }

    public function enroll(Course $course)
    {
        $student = auth()->user();
        
        if (!$student->isStudent()) {
            return back()->with('error', 'Only students can enroll in courses.');
        }

        $existing = Enrollment::where('course_id', $course->id)
                             ->where('student_id', $student->id)
                             ->first();

        if ($existing) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        Enrollment::create([
            'course_id' => $course->id,
            'student_id' => $student->id,
            'progress' => 0,
        ]);

        return back()->with('success', 'Successfully enrolled in the course!');
    }
}