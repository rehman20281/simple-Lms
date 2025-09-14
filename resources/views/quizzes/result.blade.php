@extends('layouts.app')

@section('title', 'Quiz Result')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold mb-2">Quiz Results</h1>
            <h2 class="text-xl text-gray-600">{{ $submission->quiz->title }}</h2>
            <p class="text-gray-500">Course: {{ $submission->quiz->course->title }}</p>
        </div>

        <div class="bg-gray-50 rounded-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                <div>
                    <p class="text-sm text-gray-600">Your Score</p>
                    <p class="text-3xl font-bold {{ $submission->score >= $submission->quiz->passing_score ? 'text-green-600' : 'text-red-600' }}">
                        {{ number_format($submission->score, 1) }}%
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Passing Score</p>
                    <p class="text-2xl font-semibold text-gray-700">{{ $submission->quiz->passing_score }}%</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Status</p>
                    <p class="text-xl font-bold {{ $submission->score >= $submission->quiz->passing_score ? 'text-green-600' : 'text-red-600' }}">
                        {{ $submission->score >= $submission->quiz->passing_score ? 'PASSED' : 'FAILED' }}
                    </p>
                </div>
            </div>
        </div>

        @if($submission->score >= $submission->quiz->passing_score)
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <div class="text-green-600 mr-3">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-green-800 font-semibold">Congratulations!</h3>
                    <p class="text-green-700">You have successfully passed this quiz.</p>
                </div>
            </div>
        </div>
        @else
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <div class="text-red-600 mr-3">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-red-800 font-semibold">Quiz Not Passed</h3>
                    <p class="text-red-700">You need {{ $submission->quiz->passing_score }}% to pass. Please review the course material and try again.</p>
                </div>
            </div>
        </div>
        @endif

        <div class="text-center">
            <a href="{{ route('courses.show', $submission->quiz->course) }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 mr-4">
                Back to Course
            </a>
            <a href="{{ route('student.dashboard') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                Dashboard
            </a>
        </div>
    </div>
</div>
@endsection