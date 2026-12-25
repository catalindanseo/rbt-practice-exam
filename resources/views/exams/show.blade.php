@php
    $title = $exam->title . ' | ' . config('site.name');
    $description = Str::limit(Str::squish($exam->description ?? ''), 155) ?: 'Take the free ' . $exam->title . ' practice test for the RBT exam, with instant scoring and explanations.';
    $hasQuestions = $exam->questions()->exists();
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" livewire focus>
    <h1 class="mb-4 text-heading">{{ $exam->title }}</h1>

    @if(!$hasQuestions)
        <p class="text-lead">Questions for this practice test are coming soon.</p>

        <a href="{{ route('home') }}#tests" class="mt-6 btn btn-primary">See the other tests</a>
    @elseif($exam->duration_minutes)
        <livewire:mock-exam :exam="$exam" />
    @else
        <livewire:questions :exam="$exam" />
    @endif

    {{-- the description comes after the test, so the first question is visible right away --}}
    @if($exam->description && !($hasQuestions && $exam->duration_minutes))
        <p class="mt-12 max-w-prose text-ink-muted">{{ $exam->description }}</p>
    @endif
</x-layout>
