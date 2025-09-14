@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Student Dashboard</h1>
    <a href="{{ route('courses.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Browse Courses
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Enrolled Courses -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">My Enrolled Courses</h2>
        
        @if($enrollments->count() > 0)
            <div class="space-y-4">
                @foreach($enrollments as $enrollment)
                <div class="border rounded-lg p-4">
                    <h3 class="font-semibold">{{ $enrollment->course->title }}</h3>
                    <p class="text-gray-600 text-sm mb-2">{{ Str::limit($enrollment->course->description, 100) }}</p>
                    
                    <div class="mb-2">
                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                            <span>Progress</span>
                            <span>{{ $enrollment->progress }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $enrollment->progress }}%"></div>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Enrolled: {{ $enrollment->enrolled_at->format('M d, Y') }}</span>
                        <a href="{{ route('courses.show', $enrollment->course) }}" class="text-blue-600 hover:underline">Continue</a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">You haven't enrolled in any courses yet.</p>
        @endif
    </div>

    <!-- Certificates -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">My Certificates</h2>
        
        @if($certificates->count() > 0)
            <div class="space-y-4">
                @foreach($certificates as $certificate)
                <div class="border rounded-lg p-4">
                    <h3 class="font-semibold">{{ $certificate->course->title }}</h3>
                    <p class="text-sm text-gray-600">Certificate #{{ $certificate->certificate_number }}</p>
                    <p class="text-sm text-gray-500">Issued: {{ $certificate->issued_at->format('M d, Y') }}</p>
                    <a href="{{ route('certificates.download', $certificate) }}" class="mt-2 bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 inline-block">
                        Download PDF
                    </a>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">No certificates earned yet. Complete courses and pass quizzes to earn certificates!</p>
        @endif
    </div>
</div>
@endsection