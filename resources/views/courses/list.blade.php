@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>

    <p>
        <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    </p>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Code</th>
                <th>Description</th>
                <th>Owner</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->title }}</td>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->description ?? '—' }}</td>
                    <td>{{ $course->user?->name ?? 'Unassigned' }}</td>
                    <td>
                        @can('manage-course', $course)
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            |
                            <a href="{{ route('courses.edit', $course) }}">Edit</a>
                            |
                            <form method="POST" action="{{ route('courses.destroy', $course) }}" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.title)}</td>
                    <td>${escapeHtml(course.code)}</td>
                    <td>${description}</td>
                    <td>${owner}</td>
                    <td>
                        <a href="/courses/${escapeHtml(course.id)}">View</a>
                        |
                        <a href="/courses/${escapeHtml(course.id)}/edit">Edit</a>
                        |
                        <form action="/courses/${escapeHtml(course.id)}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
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
                    courseResults.innerHTML = '<tr><td colspan="6">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                courseResults.innerHTML = '<tr><td colspan="6">Failed to load courses. Please try again.</td></tr>';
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
