@use('App\Support\StudyGuide')
@php
    $name = $domain->getLabel();
    $title = 'RBT ' . $name . ' Practice Questions | ' . config('site.name');
    $description = 'Free RBT practice questions on ' . $name . ' for the 3rd edition outline. Check every answer right away and read why it is correct.';
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" livewire focus>
    <div class="mb-5 flex items-center gap-3">
        <x-area-icon :domain="$domain" />

        <h1 class="text-heading">RBT {{ $name }} practice questions</h1>
    </div>

    @if($hasQuestions)
        <livewire:questions :domain="$domain" />
    @else
        <p class="text-lead">Questions for this content area are coming soon.</p>
    @endif

    <section class="mt-16 border-t border-line pt-10" data-area="{{ $domain->value }}">
        <h2 class="text-heading">What is in {{ $name }}?</h2>

        <p class="mt-3 max-w-prose">{{ $domain->description() }} The official exam has {{ $domain->officialQuestions() }} scored questions from this area. Read about each task in the <a href="{{ route('study-guide.area', $domain) }}" class="link">{{ $name }} study guide</a>:</p>

        <ul class="mt-4 grid gap-x-14 md:grid-cols-2">
            @foreach(StudyGuide::area($domain)['tasks'] as $code => $task)
                <li><a href="{{ StudyGuide::task($code)['url'] }}" class="flex gap-3 py-1.5 leading-snug hover:text-(--area)"><b class="w-11 flex-none text-(--area)">{{ $code }}</b> {{ $task['name'] }}</a></li>
            @endforeach
        </ul>
    </section>
</x-layout>
