@extends('layouts.app')

@section('title', $lesson->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h1 class="text-3xl font-bold mb-2">{{ $lesson->title }}</h1>
                <p class="text-gray-600">Course: {{ $course->title }}</p>
            </div>
            <a href="{{ route('courses.show', $course) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Back to Course
            </a>
        </div>

        @if($lesson->video_url)
        <div class="mb-6">
            @php
                $embedUrl = $lesson->video_url;
                if (strpos($lesson->video_url, 'youtube.com/watch') !== false) {
                    $embedUrl = str_replace('youtube.com/watch?v=', 'youtube.com/embed/', $lesson->video_url);
                } elseif (strpos($lesson->video_url, 'youtu.be/') !== false) {
                    $embedUrl = str_replace('youtu.be/', 'youtube.com/embed/', $lesson->video_url);
                }
            @endphp
            <iframe src="{{ $embedUrl }}" class="w-full h-96 rounded" frameborder="0" allowfullscreen></iframe>
        </div>
        @endif

        @if($lesson->content)
        <div class="prose max-w-none mb-6">
            {!! nl2br(e($lesson->content)) !!}
        </div>
        @endif

        @if($enrollment && auth()->user()->isStudent())
        <form method="POST" action="{{ route('student.lessons.complete', [$course, $lesson]) }}">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Mark as Complete
            </button>
        </form>
        @endif
    </div>
</div>
@endsection