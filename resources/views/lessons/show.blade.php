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
                $videoId = '';
                if (strpos($lesson->video_url, 'youtube.com/watch') !== false) {
                    parse_str(parse_url($lesson->video_url, PHP_URL_QUERY), $params);
                    $videoId = $params['v'] ?? '';
                } elseif (strpos($lesson->video_url, 'youtu.be/') !== false) {
                    $videoId = basename(parse_url($lesson->video_url, PHP_URL_PATH));
                }
            @endphp
            
            @if($videoId)
            <div id="youtube-player" class="w-full h-96 rounded"></div>
            <div class="mt-2 text-sm text-gray-600">
                Watch Progress: <span id="watch-progress">0%</span>
            </div>
            
            <script>
                let player;
                let watchTime = 0;
                let videoDuration = {{ $lesson->video_duration ?? 0 }};
                let trackingInterval;
                
                function onYouTubeIframeAPIReady() {
                    player = new YT.Player('youtube-player', {
                        height: '384',
                        width: '100%',
                        videoId: '{{ $videoId }}',
                        events: {
                            'onReady': onPlayerReady,
                            'onStateChange': onPlayerStateChange
                        }
                    });
                }
                
                function onPlayerReady(event) {
                    if (!videoDuration) {
                        videoDuration = player.getDuration();
                    }
                }
                
                function onPlayerStateChange(event) {
                    if (event.data == YT.PlayerState.PLAYING) {
                        startTracking();
                    } else {
                        stopTracking();
                        updateWatchTime();
                    }
                }
                
                function startTracking() {
                    trackingInterval = setInterval(() => {
                        watchTime++;
                        updateProgress();
                        
                        // Send to server every 10 seconds
                        if (watchTime % 10 === 0) {
                            updateWatchTime();
                        }
                        
                        // Auto-complete at 90%
                        if (videoDuration && watchTime >= (videoDuration * 0.9)) {
                            autoCompleteLesson();
                        }
                    }, 1000);
                }
                
                function stopTracking() {
                    if (trackingInterval) {
                        clearInterval(trackingInterval);
                    }
                }
                
                function updateProgress() {
                    if (videoDuration) {
                        const progress = Math.min(100, (watchTime / videoDuration) * 100);
                        document.getElementById('watch-progress').textContent = Math.floor(progress) + '%';
                    }
                }
                
                function updateWatchTime() {
                    fetch('{{ route('lessons.watch-time', [$course, $lesson]) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ watch_time: watchTime })
                    });
                }
                
                function autoCompleteLesson() {
                    fetch('{{ route('student.lessons.complete', [$course, $lesson]) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    }).then(() => {
                        location.reload();
                    });
                }
            </script>
            <script src="https://www.youtube.com/iframe_api"></script>
            @else
            <iframe src="{{ $embedUrl }}" class="w-full h-96 rounded" frameborder="0" allowfullscreen></iframe>
            @endif
        </div>
        @endif

        @if($lesson->content)
        <div class="prose max-w-none mb-6">
            {!! nl2br(e($lesson->content)) !!}
        </div>
        @endif

        @if($enrollment && auth()->user()->isStudent())
            @php
                $isCompleted = $lesson->isCompletedBy(auth()->id());
            @endphp
            
            @if($isCompleted)
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded">
                    ✓ Lesson Completed
                </div>
            @else
                <form method="POST" action="{{ route('student.lessons.complete', [$course, $lesson]) }}">
                    @csrf
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Mark as Complete
                    </button>
                </form>
            @endif
        @endif
    </div>
</div>
@endsection