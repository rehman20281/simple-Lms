<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Submission;
use App\Models\Certificate;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class QuizController extends Controller
{
    use AuthorizesRequests;
    public function create(Course $course)
    {
        $this->authorize('update', $course);
        return view('quizzes.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'passing_score' => 'required|integer|min:1|max:100',
        ]);

        $quiz = $course->quizzes()->create($request->all());

        return redirect()->route('instructor.quizzes.questions.create', $quiz)->with('success', 'Quiz created! Now add questions.');
    }

    public function show(Quiz $quiz)
    {
        $quiz->load(['questions', 'course']);
        
        $hasSubmission = false;
        if (auth()->check() && auth()->user()->isStudent()) {
            $hasSubmission = Submission::where('quiz_id', $quiz->id)
                                      ->where('student_id', auth()->id())
                                      ->exists();
        }

        return view('quizzes.show', compact('quiz', 'hasSubmission'));
    }

    public function take(Quiz $quiz)
    {
        $student = auth()->user();
        
        if (!$student->isStudent()) {
            return back()->with('error', 'Only students can take quizzes.');
        }

        $enrollment = Enrollment::where('course_id', $quiz->course_id)
                               ->where('student_id', $student->id)
                               ->first();

        if (!$enrollment) {
            return back()->with('error', 'You must be enrolled to take this quiz.');
        }

        $hasSubmission = Submission::where('quiz_id', $quiz->id)
                                  ->where('student_id', $student->id)
                                  ->exists();

        if ($hasSubmission) {
            return back()->with('error', 'You have already taken this quiz.');
        }

        $quiz->load('questions');
        return view('quizzes.take', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $student = auth()->user();
        $answers = $request->input('answers', []);
        
        $score = 0;
        $totalQuestions = $quiz->questions()->count();
        
        foreach ($quiz->questions as $question) {
            $userAnswer = $answers[$question->id] ?? null;
            if ($userAnswer === $question->correct_answer) {
                $score++;
            }
        }

        $percentage = $totalQuestions > 0 ? ($score / $totalQuestions) * 100 : 0;

        $submission = Submission::create([
            'student_id' => $student->id,
            'quiz_id' => $quiz->id,
            'score' => $percentage,
            'answers' => $answers,
        ]);

        // Check if student passed and course is completed
        if ($percentage >= $quiz->passing_score) {
            $enrollment = Enrollment::where('course_id', $quiz->course_id)
                                   ->where('student_id', $student->id)
                                   ->first();

            if ($enrollment && $enrollment->progress >= 100) {
                // Generate certificate
                Certificate::firstOrCreate([
                    'student_id' => $student->id,
                    'course_id' => $quiz->course_id,
                ]);
            }
        }
        
        // Also check if course is completed after passing quiz
        if ($percentage >= $quiz->passing_score) {
            $enrollment = Enrollment::where('course_id', $quiz->course_id)
                                   ->where('student_id', $student->id)
                                   ->first();
                                   
            if ($enrollment) {
                Certificate::firstOrCreate([
                    'student_id' => $student->id,
                    'course_id' => $quiz->course_id,
                ]);
            }
        }

        return redirect()->route('quizzes.result', $submission)->with('success', 'Quiz submitted successfully!');
    }

    public function result(Submission $submission)
    {
        $submission->load(['quiz.course', 'student']);
        return view('quizzes.result', compact('submission'));
    }

    public function createQuestion(Quiz $quiz)
    {
        return view('questions.create', compact('quiz'));
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'correct_answer' => 'required|string',
        ]);

        $quiz->questions()->create($request->all());

        return back()->with('success', 'Question added successfully!');
    }
}