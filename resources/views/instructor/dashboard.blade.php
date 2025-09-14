@extends('layouts.app')

@section('title', 'Instructor Dashboard')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Instructor Dashboard</h1>
    <a href="{{ route('instructor.courses.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Create New Course
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700">Total Courses</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $stats['total_courses'] }}</p>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700">Total Students</h3>
        <p class="text-3xl font-bold text-green-600">{{ $stats['total_students'] }}</p>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700">Approved Courses</h3>
        <p class="text-3xl font-bold text-green-600">{{ $stats['approved_courses'] }}</p>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700">Pending Courses</h3>
        <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_courses'] }}</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-bold mb-4">My Courses</h2>
    
    @if($courses->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-2 text-left">Course Title</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Students</th>
                        <th class="px-4 py-2 text-left">Price</th>
                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses as $course)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $course->title }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 text-xs rounded-full 
                                @if($course->status === 'approved') bg-green-100 text-green-800
                                @elseif($course->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($course->status === 'rejected') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($course->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2">{{ $course->enrollments_count }}</td>
                        <td class="px-4 py-2">${{ number_format($course->price, 2) }}</td>
                        <td class="px-4 py-2">
                            <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:underline mr-2">View</a>
                            <a href="{{ route('instructor.courses.edit', $course) }}" class="text-green-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-gray-500">You haven't created any courses yet.</p>
    @endif
</div>
@endsection