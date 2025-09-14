@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h1 class="text-3xl font-bold mb-2">{{ $course->title }}</h1>
                <p class="text-gray-600 mb-4">{{ $course->description }}</p>
                <p class="text-sm text-gray-500">Instructor: {{ $course->instructor->name }}</p>
                <p class="text-2xl font-bold text-green-600">${{ number_format($course->price, 2) }}</p>
            </div>
            
            @auth
                @if(auth()->user()->isStudent())
                    @if(!$enrolled)
                        <form method="POST" action="{{ route('student.courses.enroll', $course) }}">
                            @csrf
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                                Enroll Now
                            </button>
                        </form>
                    @else
                        <span class="bg-green-100 text-green-800 px-4 py-2 rounded">Enrolled</span>
                    @endif
                @elseif(auth()->user()->isInstructor() && auth()->id() === $course->instructor_id)
                    <div class="space-x-2">
                        <a href="{{ route('instructor.courses.edit', $course) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">
                            Edit Course
                        </a>
                        <a href="{{ route('instructor.lessons.create', $course) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Add Lesson
                        </a>
                        <a href="{{ route('instructor.quizzes.create', $course) }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                            Add Quiz
                        </a>
                    </div>
                @endif
            @endauth
        </div>
    </div>

    <!-- Lessons -->
    @if($course->lessons->count() > 0)
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">Lessons</h2>
        <div class="space-y-2">
            @foreach($course->lessons as $lesson)
            <div class="flex justify-between items-center p-3 border rounded">
                <div>
                    <h3 class="font-semibold">{{ $lesson->title }}</h3>
                    @if($lesson->video_url)
                        <span class="text-sm text-blue-600">📹 Video Lesson</span>
                    @endif
                </div>
                @if($enrolled || (auth()->check() && auth()->id() === $course->instructor_id))
                    <a href="{{ route('lessons.show', [$course, $lesson]) }}" class="text-blue-600 hover:underline">
                        View Lesson
                    </a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Quizzes -->
    @if($course->quizzes->count() > 0)
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Quizzes</h2>
        <div class="space-y-2">
            @foreach($course->quizzes as $quiz)
            <div class="flex justify-between items-center p-3 border rounded">
                <div>
                    <h3 class="font-semibold">{{ $quiz->title }}</h3>
                    <span class="text-sm text-gray-600">Passing Score: {{ $quiz->passing_score }}%</span>
                </div>
                @if($enrolled || (auth()->check() && auth()->id() === $course->instructor_id))
                    <a href="{{ route('quizzes.show', $quiz) }}" class="text-blue-600 hover:underline">
                        View Quiz
                    </a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection