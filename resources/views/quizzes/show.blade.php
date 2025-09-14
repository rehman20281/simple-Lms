@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h1 class="text-3xl font-bold mb-2">{{ $quiz->title }}</h1>
                <p class="text-gray-600">Course: {{ $quiz->course->title }}</p>
                <p class="text-sm text-gray-500">Passing Score: {{ $quiz->passing_score }}%</p>
            </div>
            <a href="{{ route('courses.show', $quiz->course) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Back to Course
            </a>
        </div>

        @if($quiz->questions->count() > 0)
            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-4">Questions ({{ $quiz->questions->count() }})</h3>
                <div class="space-y-4">
                    @foreach($quiz->questions as $question)
                    <div class="border rounded p-4">
                        <p class="font-medium mb-2">{{ $question->question_text }}</p>
                        <ul class="list-disc list-inside text-sm text-gray-600">
                            @foreach($question->options as $option)
                            <li>{{ $option }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endforeach
                </div>
            </div>

            @if(auth()->check() && auth()->user()->isStudent() && !$hasSubmission)
            <a href="{{ route('student.quizzes.take', $quiz) }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Take Quiz
            </a>
            @elseif($hasSubmission)
            <p class="text-green-600 font-medium">You have already completed this quiz.</p>
            @endif
        @else
            <p class="text-gray-500">No questions added yet.</p>
            @if(auth()->check() && auth()->user()->isInstructor() && auth()->id() === $quiz->course->instructor_id)
            <a href="{{ route('instructor.quizzes.questions.create', $quiz) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Add Questions
            </a>
            @endif
        @endif
    </div>
</div>
@endsection