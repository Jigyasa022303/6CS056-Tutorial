
<aside class="w-full md:w-64 md:min-h-screen shrink-0 bg-gray-900 text-white p-5">

    <div class="text-2xl font-bold mb-8 border-b border-gray-700 pb-4">
        Task Manager
    </div>

    <nav class="flex flex-col gap-3">

        @auth

        <a href="{{ route('tasks.index') }}"
           class="block px-4 py-3 rounded-lg hover:bg-gray-700 transition">
            Tasks
        </a>

        <a href="{{ route('tasks.create') }}"
           class="block px-4 py-3 rounded-lg hover:bg-gray-700 transition">
            + Create Task
        </a>

        <div class="mt-6 border-t border-gray-700 pt-4 text-sm text-gray-300">
            Logged In As:
            <span class="block mt-1 font-semibold text-white">
                {{ auth()->user()->name }}
            </span>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <x-button type="submit">Log out</x-button>
        </form>

        @endauth

        @guest

        <a href="{{ route('login') }}"
           class="block px-4 py-3 rounded-lg hover:bg-gray-700 transition">
            Log in
        </a>

        <a href="{{ route('register') }}"
           class="block px-4 py-3 rounded-lg hover:bg-gray-700 transition">
            Register
        </a>

        @endguest

    </nav>
</aside>
