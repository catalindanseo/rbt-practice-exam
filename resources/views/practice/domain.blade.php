@php
    $title = $domain->getLabel() . ' Practice Questions | RBT Practice Exam';
    $description = 'Free RBT practice questions on ' . $domain->getLabel() . ', with instant feedback and explanations.';
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" livewire>
    <h1 class="text-xl font-medium md:text-2xl">{{ $domain->getLabel() }} Practice Questions</h1>

    @if($hasQuestions)
        <livewire:questions :domain="$domain" />
    @else
        <p class="mt-6 text-lg text-gray-700">Questions for this content area are coming soon.</p>
    @endif

    <p class="mt-12 text-gray-700">
        {{ $domain->description() }} The official exam has {{ $domain->officialQuestions() }} scored questions from this area.
    </p>
</x-layout>
