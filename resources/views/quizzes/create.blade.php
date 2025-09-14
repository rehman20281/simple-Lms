@extends('layouts.app')

@section('title', 'Create Quiz')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-6">Create Quiz for "{{ $course->title }}"</h2>
    
    <form method="POST" action="{{ route('instructor.quizzes.store', $course) }}">
        @csrf
        
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Quiz Title</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-6">
            <label for="passing_score" class="block text-sm font-medium text-gray-700 mb-2">Passing Score (%)</label>
            <input type="number" id="passing_score" name="passing_score" value="{{ old('passing_score', 70) }}" min="1" max="100"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            @error('passing_score')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-between">
            <a href="{{ route('courses.show', $course) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Cancel
            </a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Create Quiz
            </button>
        </div>
    </form>
</div>
@endsection