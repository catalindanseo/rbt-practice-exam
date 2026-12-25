<x-layout :title="'Practice Missed Questions | ' . config('site.name')" description="Practice the RBT exam questions you missed." :exams="$exams" livewire focus noindex>
    <h1 class="mb-4 text-heading">Practice your missed questions</h1>

    <livewire:questions missed />
</x-layout>
