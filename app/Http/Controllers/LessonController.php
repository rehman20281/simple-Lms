<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class LessonController extends Controller
{
    use AuthorizesRequests;
    public function create(Course $course)
    {
        $this->authorize('update', $course);
        return view('lessons.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url',
            'order' => 'required|integer|min:1',
        ]);

        $course->lessons()->create($request->all());

        return redirect()->route('courses.show', $course)->with('success', 'Lesson created successfully!');
    }

    public function show(Course $course, Lesson $lesson)
    {
        $enrollment = null;
        if (auth()->check() && auth()->user()->isStudent()) {
            $enrollment = Enrollment::where('course_id', $course->id)
                                   ->where('student_id', auth()->id())
                                   ->first();
        }

        return view('lessons.show', compact('course', 'lesson', 'enrollment'));
    }

    public function complete(Course $course, Lesson $lesson)
    {
        $student = auth()->user();
        
        if (!$student->isStudent()) {
            return back()->with('error', 'Only students can complete lessons.');
        }

        $enrollment = Enrollment::where('course_id', $course->id)
                               ->where('student_id', $student->id)
                               ->first();

        if (!$enrollment) {
            return back()->with('error', 'You must be enrolled to complete lessons.');
        }

        $totalLessons = $course->lessons()->count();
        $completedLessons = $enrollment->progress + 1;
        $progress = min(100, ($completedLessons / $totalLessons) * 100);

        $enrollment->update(['progress' => $progress]);

        return back()->with('success', 'Lesson completed!');
    }
}