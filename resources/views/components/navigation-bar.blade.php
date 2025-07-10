<div class="bg-gray-900 text-white px-5 md:px-16">
    <div class="max-w-screen-2xl mx-auto flex items-center justify-center gap-2 flex-wrap">
        <a href="{{ route('home') }}" class="block px-4 py-2 {{ request()->routeIs('home') ? 'bg-gray-700' : '' }}">
            RBT Practice Exam
        </a>

        @foreach($exams as $exam)
            <a href="{{ route('exam.show', $exam->slug) }}" class="block px-4 py-2 {{ request()->route('slug') === $exam->slug ? 'bg-gray-700' : '' }}">
                {{ $exam->title }}
            </a>
        @endforeach
    </div>
</div>
