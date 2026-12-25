{{-- Where the study guide explains the task that a question is about --}}
@if($task = $question->studyTask())
    <p class="mt-2 text-small">Study guide: <a href="{{ $task['url'] }}" class="link">{{ $task['code'] }} {{ $task['name'] }}</a></p>
@endif
