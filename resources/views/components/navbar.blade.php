<nav>
    <div class="nav-links">
        @auth
            <a href="{{ route('courses.index') }}">Courses</a>
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('contacts.index') }}">Contacts</a>
        @endauth
    </div>

    <div class="nav-user">
        @auth
            <span>
                {{ auth()->user()->name }}
                @if (auth()->user()->role === 'admin')
                    (Admin)
                @endif
            </span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit">Log out</button>
            </form>
        @endauth
        @guest
            <a href="{{ route('login') }}">Log in</a>
            <a href="{{ route('register') }}">Register</a>
        @endguest
    </div>
</nav>
