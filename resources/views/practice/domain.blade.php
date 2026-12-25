@php
    $title = $domain->getLabel() . ' Practice Questions | ' . config('site.name');
    $description = 'Free RBT practice questions on ' . $domain->getLabel() . ', with instant feedback and explanations.';
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" livewire>
    <h1 class="text-2xl font-bold md:text-3xl">{{ $domain->getLabel() }} Practice Questions</h1>

    @if($hasQuestions)
        <livewire:questions :domain="$domain" />
    @else
        <p class="mt-6 text-lg text-ink-soft">Questions for this content area are coming soon.</p>
    @endif

    <p class="mt-12 text-ink-soft">
        {{ $domain->description() }} The official exam has {{ $domain->officialQuestions() }} scored questions from this area.
    </p>
</x-layout>
