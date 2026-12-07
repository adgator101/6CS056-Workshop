<nav>
    <a href="{{ route('contacts.index') }}">Contacts</a>
    |
    @auth
        <a href="{{ route('tasks.index') }}">Tasks</a>
        |
        <a href="{{ route('tasks.create') }}">Create Task</a>
        |
        <span>
            {{ auth()->user()->name }}
            @if (auth()->user()->isAdmin())
                (Admin)
            @endif
        </span>
        |
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
            @csrf
            <button type="submit">Log out</button>
        </form>
    @endauth
    @guest
        <a href="{{ route('login') }}">Log in</a>
        |
        <a href="{{ route('register') }}">Register</a>
    @endguest
</nav>
