<nav class="bg-white border-b h-16 flex items-center justify-between px-6">

    <h2 class="font-semibold">
        Dashboard
    </h2>

    <div class="flex items-center gap-4">

        <span>
            {{ auth()->user()->name }}
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                class="bg-red-500 text-white px-3 py-2 rounded">
                Logout
            </button>
        </form>

    </div>

</nav>