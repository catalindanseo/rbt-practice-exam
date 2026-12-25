<x-layout title="Page not found | {{ config('site.name') }}" description="This page does not exist." :exams="App\Models\Exam::all()" noindex>
    <h1 class="text-title">We can't find this page</h1>

    <p class="mt-5 text-lead max-w-prose">The address may be wrong, or the page was moved. These are good places to start again:</p>

    <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
        <a href="{{ route('home') }}" class="btn btn-primary">Practice questions</a>
        <a href="{{ route('study-guide') }}" class="btn btn-secondary">Study guide</a>
        <a href="{{ route('exam-guide') }}" class="btn btn-secondary">Exam guide</a>
    </div>
</x-layout>
