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

        // Check if already completed
        $completion = \App\Models\LessonCompletion::where('student_id', $student->id)
                                                  ->where('lesson_id', $lesson->id)
                                                  ->first();

        if ($completion && $completion->completed) {
            return back()->with('error', 'Lesson already completed!');
        }

        // Create or update completion
        \App\Models\LessonCompletion::updateOrCreate(
            ['student_id' => $student->id, 'lesson_id' => $lesson->id],
            ['completed' => true, 'watch_time' => $lesson->video_duration ?? 0]
        );

        // Calculate progress based on completed lessons
        $totalLessons = $course->lessons()->count();
        $completedLessons = \App\Models\LessonCompletion::where('student_id', $student->id)
                                                        ->whereHas('lesson', function($q) use ($course) {
                                                            $q->where('course_id', $course->id);
                                                        })
                                                        ->where('completed', true)
                                                        ->count();

        $progress = $totalLessons > 0 ? ($completedLessons / $totalLessons) * 100 : 0;
        $enrollment->update(['progress' => $progress]);

        // Check for certificate generation
        if ($progress >= 100) {
            $passedQuiz = \App\Models\Submission::where('student_id', $student->id)
                ->whereHas('quiz', function($q) use ($course) {
                    $q->where('course_id', $course->id);
                })
                ->whereRaw('score >= (SELECT passing_score FROM quizzes WHERE course_id = ? LIMIT 1)', [$course->id])
                ->exists();
                
            if ($passedQuiz) {
                \App\Models\Certificate::firstOrCreate([
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                ]);
            }
        }

        return back()->with('success', 'Lesson completed!');
    }

    public function updateWatchTime(Request $request, Course $course, Lesson $lesson)
    {
        $student = auth()->user();
        $watchTime = $request->input('watch_time', 0);
        
        if (!$student->isStudent()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        \App\Models\LessonCompletion::updateOrCreate(
            ['student_id' => $student->id, 'lesson_id' => $lesson->id],
            ['watch_time' => $watchTime]
        );

        // Auto-complete if watched 90% of video
        if ($lesson->video_duration && $watchTime >= ($lesson->video_duration * 0.9)) {
            \App\Models\LessonCompletion::where('student_id', $student->id)
                                        ->where('lesson_id', $lesson->id)
                                        ->update(['completed' => true]);
        }

        return response()->json(['success' => true]);
    }
}