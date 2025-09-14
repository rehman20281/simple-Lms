@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700">Total Users</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $stats['total_users'] }}</p>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700">Instructors</h3>
        <p class="text-3xl font-bold text-green-600">{{ $stats['total_instructors'] }}</p>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700">Students</h3>
        <p class="text-3xl font-bold text-purple-600">{{ $stats['total_students'] }}</p>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700">Total Courses</h3>
        <p class="text-3xl font-bold text-orange-600">{{ $stats['total_courses'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700">Active Courses</h3>
        <p class="text-3xl font-bold text-green-600">{{ $stats['active_courses'] }}</p>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700">Pending Courses</h3>
        <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_courses'] }}</p>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700">Total Enrollments</h3>
        <p class="text-3xl font-bold text-indigo-600">{{ $stats['total_enrollments'] }}</p>
    </div>
</div>


<div class="bg-white rounded-lg shadow-md p-6 mt-6">
    <h2 class="text-xl font-bold mb-4">All Courses Management</h2>
    
    <div class="overflow-x-auto">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-2 text-left">Course Title</th>
                    <th class="px-4 py-2 text-left">Instructor</th>
                    <th class="px-4 py-2 text-left">Price</th>
                    <th class="px-4 py-2 text-left">Current Status</th>
                    <th class="px-4 py-2 text-left">Change Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($all_courses as $course)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $course->title }}</td>
                    <td class="px-4 py-2">{{ $course->instructor->name }}</td>
                    <td class="px-4 py-2">${{ number_format($course->price, 2) }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 text-xs rounded-full 
                            @if($course->status === 'approved') bg-green-100 text-green-800
                            @elseif($course->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($course->status === 'rejected') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($course->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-2">
                        <form method="POST" action="{{ route('admin.courses.status', $course) }}" class="inline">
                            @csrf
                            <select name="status" onchange="this.form.submit()" class="text-sm border rounded px-2 py-1">
                                <option value="draft" {{ $course->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="pending" {{ $course->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ $course->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ $course->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection