@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Browse, search, and manage available training courses.</p>
        </div>

        <a href="{{ route('courses.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors whitespace-nowrap">
            Create Course
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-200 sm:p-5">
            <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1.5">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                autocomplete="off"
                class="block w-full sm:max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Code</th>
                        <th class="px-4 py-3">Description</th>
                        <th class="px-4 py-3">Owner</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->title }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700">
                                    {{ $course->code }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600 max-w-xs truncate">{{ $course->description ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $course->user?->name ?? 'Unassigned' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @can('manage-course', $course)
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('courses.show', $course) }}"
                                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                            View
                                        </a>
                                        <a href="{{ route('courses.edit', $course) }}"
                                            class="inline-flex items-center rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 hover:bg-blue-100 transition-colors">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('courses.destroy', $course) }}" class="inline"
                                            onsubmit="return confirm('Are you sure you want to delete this record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="cursor-pointer inline-flex items-center rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100 transition-colors">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout = null;
        let searchController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const description = course.description ? escapeHtml(course.description) : '—';
            const owner = course.user?.name ? escapeHtml(course.user.name) : 'Unassigned';

            return `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 text-gray-500 whitespace-nowrap">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.title)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700">
                            ${escapeHtml(course.code)}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-600 max-w-xs truncate">${description}</td>
                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">${owner}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <a href="/courses/${escapeHtml(course.id)}"
                                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                View
                            </a>
                            <a href="/courses/${escapeHtml(course.id)}/edit"
                                class="inline-flex items-center rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 hover:bg-blue-100 transition-colors">
                                Edit
                            </a>
                            <form action="/courses/${escapeHtml(course.id)}" method="POST" class="inline"
                                onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit"
                                    class="cursor-pointer inline-flex items-center rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100 transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (searchController) {
                searchController.abort();
            }

            searchController = new AbortController();

            try {
                const params = new URLSearchParams({ search });
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    signal: searchController.signal,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                courseResults.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-red-600">Failed to load courses. Please try again.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });
    </script>
@endsection
