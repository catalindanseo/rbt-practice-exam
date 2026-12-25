@php
    $title = $domain->getLabel() . ' Practice Questions | ' . config('site.name');
    $description = 'Free RBT practice questions on ' . $domain->getLabel() . ', with instant feedback and explanations.';
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" livewire focus>
    <div class="mb-5 flex items-center gap-3">
        <x-area-icon :domain="$domain" />

        <h1 class="text-heading">{{ $domain->getLabel() }} Practice Questions</h1>
    </div>

    @if($hasQuestions)
        <livewire:questions :domain="$domain" />
    @else
        <p class="text-lead">Questions for this content area are coming soon.</p>
    @endif

    <p class="mt-12 max-w-prose text-ink-muted">
        {{ $domain->description() }} The official exam has {{ $domain->officialQuestions() }} scored questions from this area.
    </p>
</x-layout>
