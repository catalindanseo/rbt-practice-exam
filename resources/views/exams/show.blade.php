@php
    $title = $exam->title . ' | RBT Practice Exam';
    $description = Str::limit(Str::squish($exam->description ?? ''), 155) ?: 'Take the free ' . $exam->title . ' practice test for the RBT exam, with instant scoring and explanations.';
    $hasQuestions = $exam->questions()->exists();
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" livewire>
    <h1 class="text-xl font-medium md:text-2xl">{{ $exam->title }}</h1>

    @if(!$hasQuestions)
        <p class="mt-6 text-lg text-gray-700">Questions for this practice test are coming soon.</p>

        <a href="{{ route('home') }}#tests" class="mt-6 inline-block bg-blue-600 rounded-full px-6 py-3 text-white">See the other tests</a>
    @elseif($exam->duration_minutes)
        <livewire:mock-exam :exam="$exam" />
    @else
        <livewire:questions :exam="$exam" />
    @endif

    {{-- the description comes after the test, so the first question is visible right away --}}
    @if($exam->description && !($hasQuestions && $exam->duration_minutes))
        <p class="mt-12 text-gray-700">{{ $exam->description }}</p>
    @endif
</x-layout>
