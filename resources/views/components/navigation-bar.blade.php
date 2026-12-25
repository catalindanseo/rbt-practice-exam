{{--- --- Mobile menu -----------------------------------------------------------------------------------------------}}
<div class="block bg-gray-900 text-white flex items-center justify-center space-x-3 py-3 md:hidden">
    {{-- --- Burger menu(only for mobile) ---------------------------------------------------------------------------}}
    <svg id="burger-menu" class="w-6 h-6 block lg:hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
    </svg>

    {{-- --- Close button(only when the menu is visible) ------------------------------------------------------------}}
    <svg id="close-button" class="w-6 h-6 hidden lg:hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
    </svg>

    <span class="font-medium">Menu</span>
</div>

{{--- --- Menu items ------------------------------------------------------------------------------------------------}}
<div id="menu-items" class="bg-gray-900 text-white px-5 py-2 md:py-0 md:px-16">
    <div class="max-w-screen-2xl mx-auto flex items-center justify-center gap-2 flex-wrap">
        <a href="{{ route('home') }}" class="block px-4 py-2 {{ request()->routeIs('home') ? 'bg-gray-700' : '' }}">
            RBT Practice Exam
        </a>

        @foreach($exams as $exam)
            <a href="{{ route('exam.show', $exam->slug) }}" class="block px-4 py-2 {{ request()->route('slug') === $exam->slug ? 'bg-gray-700' : '' }}">
                {{ $exam->title }}
            </a>
        @endforeach

        <a href="{{ route('flashcards') }}" class="block px-4 py-2 {{ request()->routeIs('flashcards') ? 'bg-gray-700' : '' }}">
            Flashcards
        </a>
    </div>
</div>


<script>
    const menu = document.getElementById('menu-items');
    const burger = document.getElementById('burger-menu');
    const close = document.getElementById('close-button');

    //hide the menu if we are on mobile
    if (window.innerWidth < 768) {
        menu.classList.add('hidden');
    }

    //open menu when the burger is clicked
    burger.addEventListener('click', () => {
        menu.classList.remove('hidden');

        //hide the burger
        burger.classList.remove('block');
        burger.classList.add('hidden');

        //show the close button
        close.classList.remove('hidden');
        close.classList.add('block');
    });

    close.addEventListener('click', () => {
        menu.classList.add('hidden');

        //show the burger
        burger.classList.remove('hidden');
        burger.classList.add('block');

        //hide the close button
        close.classList.remove('block');
        close.classList.add('hidden');
    });

    //hide the menu if the client resize the window and the menu is visible
    window.addEventListener('resize', () => {
        burger.classList.remove('hidden');
        burger.classList.add('block');

        close.classList.remove('block');
        close.classList.add('hidden');

        window.innerWidth < 768 ? menu.classList.add('hidden') : menu.classList.remove('hidden');
    });
</script>
