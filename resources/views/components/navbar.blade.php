<nav class="bg-gray-900 text-white shadow-sm">
    <div class="max-w-6xl mx-auto px-4 py-3 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-6">
                <a href="{{ auth()->check() ? route('students.index') : route('login') }}"
                    class="text-lg font-semibold tracking-tight text-white hover:text-gray-200 transition-colors">
                    Institute Management
                </a>

                @auth
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('courses.index') }}"
                            class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                            Courses
                        </a>
                        <a href="{{ route('students.index') }}"
                            class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                            Students
                        </a>
                        <a href="{{ route('contacts.index') }}"
                            class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('contacts.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                            Contacts
                        </a>
                    </div>
                @endauth
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-gray-800 md:pt-0 md:border-t-0">
                @auth
                    <span class="text-sm font-medium text-gray-300">
                        {{ auth()->user()->name }}
                        @if (auth()->user()->role === 'admin')
                            <span class="ml-1 inline-flex items-center rounded-full bg-blue-600/20 px-2 py-0.5 text-xs font-medium text-blue-300">
                                Admin
                            </span>
                        @endif
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="cursor-pointer px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-red-600 hover:text-white transition-colors">
                            Log out
                        </button>
                    </form>
                @endauth
                @guest
                    <a href="{{ route('login') }}"
                        class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Log in
                    </a>
                    <a href="{{ route('register') }}"
                        class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('register') ? 'bg-blue-600 text-white' : 'bg-blue-600 text-white hover:bg-blue-700' }}">
                        Register
                    </a>
                @endguest
            </div>
        </div>
    </div>
</nav>
