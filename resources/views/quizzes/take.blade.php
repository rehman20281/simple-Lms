@extends('layouts.app')

@section('title', 'Take Quiz: ' . $quiz->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="mb-6">
            <h1 class="text-3xl font-bold mb-2">{{ $quiz->title }}</h1>
            <p class="text-gray-600">Course: {{ $quiz->course->title }}</p>
            <p class="text-sm text-gray-500">Passing Score: {{ $quiz->passing_score }}%</p>
            <p class="text-sm text-gray-500">Questions: {{ $quiz->questions->count() }}</p>
        </div>

        <form method="POST" action="{{ route('student.quizzes.submit', $quiz) }}">
            @csrf
            
            <div class="space-y-6">
                @foreach($quiz->questions as $index => $question)
                <div class="border rounded-lg p-4">
                    <h3 class="font-semibold mb-3">{{ $index + 1 }}. {{ $question->question_text }}</h3>
                    
                    <div class="space-y-2">
                        @foreach($question->options as $option)
                        <label class="flex items-center">
                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}" 
                                   class="mr-2" required>
                            <span>{{ $option }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>

            <div class="flex justify-between mt-8">
                <a href="{{ route('quizzes.show', $quiz) }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Submit Quiz
                </button>
            </div>
        </form>
    </div>
</div>
@endsection