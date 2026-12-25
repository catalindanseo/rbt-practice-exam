<x-layout :title="'Practice Missed Questions | ' . config('site.name')" description="Practice the RBT exam questions you missed." :exams="$exams" livewire>
    <h1 class="text-2xl font-bold md:text-3xl">Practice your missed questions</h1>

    <livewire:questions missed />
</x-layout>
