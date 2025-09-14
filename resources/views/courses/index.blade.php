@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Available Courses</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($courses as $course)
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">{{ $course->title }}</h3>
            <p class="text-gray-600 mb-4">{{ Str::limit($course->description, 100) }}</p>
            <p class="text-sm text-gray-500 mb-2">Instructor: {{ $course->instructor->name }}</p>
            <p class="text-lg font-bold text-green-600 mb-4">${{ number_format($course->price, 2) }}</p>
            <a href="{{ route('courses.show', $course) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                View Course
            </a>
        </div>
    @empty
        <div class="col-span-full text-center py-8">
            <p class="text-gray-500">No courses available yet.</p>
        </div>
    @endforelse
</div>
@endsection