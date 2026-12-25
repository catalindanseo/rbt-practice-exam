@php
    $title = $exam->title . ' | ' . config('site.name');
    $description = Str::limit(Str::squish($exam->description ?? ''), 155) ?: 'Take the free ' . $exam->title . ' practice test for the RBT exam, with instant scoring and explanations.';
    $hasQuestions = $exam->questions()->exists();
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" livewire>
    <h1 class="text-2xl font-bold md:text-3xl">{{ $exam->title }}</h1>

    @if(!$hasQuestions)
        <p class="mt-6 text-lg text-ink-soft">Questions for this practice test are coming soon.</p>

        <a href="{{ route('home') }}#tests" class="mt-6 btn btn-main">See the other tests</a>
    @elseif($exam->duration_minutes)
        <livewire:mock-exam :exam="$exam" />
    @else
        <livewire:questions :exam="$exam" />
    @endif

    {{-- the description comes after the test, so the first question is visible right away --}}
    @if($exam->description && !($hasQuestions && $exam->duration_minutes))
        <p class="mt-12 text-ink-soft">{{ $exam->description }}</p>
    @endif
</x-layout>
