<nav class="bg-white shadow px-6 h-16 flex items-center justify-between">

    <h2 class="font-semibold text-lg">
        Dashboard
    </h2>

    <div class="flex items-center gap-4">

        <span>
            {{ auth()->user()->name }}
        </span>

        <form method="POST"
              action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="bg-red-500 text-white px-4 py-2 rounded">
                Logout
            </button>
        </form>

    </div>

</nav>