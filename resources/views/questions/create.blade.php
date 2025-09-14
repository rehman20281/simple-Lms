@extends('layouts.app')

@section('title', 'Add Question')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-6">Add Question to "{{ $quiz->title }}"</h2>
    
    <form method="POST" action="{{ route('instructor.quizzes.questions.store', $quiz) }}">
        @csrf
        
        <div class="mb-4">
            <label for="question_text" class="block text-sm font-medium text-gray-700 mb-2">Question</label>
            <textarea id="question_text" name="question_text" rows="3" 
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('question_text') }}</textarea>
            @error('question_text')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Answer Options</label>
            <div id="options-container">
                <div class="mb-2">
                    <input type="text" name="options[]" placeholder="Option 1" value="{{ old('options.0') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="mb-2">
                    <input type="text" name="options[]" placeholder="Option 2" value="{{ old('options.1') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
            </div>
            <button type="button" onclick="addOption()" class="text-blue-600 hover:underline text-sm">+ Add Option</button>
            @error('options')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-6">
            <label for="correct_answer" class="block text-sm font-medium text-gray-700 mb-2">Correct Answer</label>
            <input type="text" id="correct_answer" name="correct_answer" value="{{ old('correct_answer') }}" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                   placeholder="Enter the exact text of the correct answer" required>
            @error('correct_answer')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-between">
            <a href="{{ route('quizzes.show', $quiz) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Back to Quiz
            </a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Add Question
            </button>
        </div>
    </form>
</div>

<script>
function addOption() {
    const container = document.getElementById('options-container');
    const div = document.createElement('div');
    div.className = 'mb-2';
    div.innerHTML = `
        <div class="flex">
            <input type="text" name="options[]" placeholder="Option ${container.children.length + 1}" 
                   class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            <button type="button" onclick="this.parentElement.parentElement.remove()" class="ml-2 text-red-600 hover:text-red-800">Remove</button>
        </div>
    `;
    container.appendChild(div);
}
</script>
@endsection