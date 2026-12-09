<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
</head>
<body>

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}">Create Course</a>

    <br><br>

    <input type="text" id="search" placeholder="Search courses by name...">

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="courseTable">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="/courses/{{ $course->id }}">View</a> |
                        <a href="/courses/{{ $course->id }}/edit">Edit</a> |
                        <form action="/courses/{{ $course->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <script>
    const searchInput = document.getElementById('search');
    const courseTable = document.getElementById('courseTable');

    let debounceTimer;
    let controller;

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);

        // Cancel the previous request.
        if (controller) {
            controller.abort();
        }

        // Wait 300ms after typing stops.
        debounceTimer = setTimeout(() => {
            controller = new AbortController();

            fetch(`/courses?search=${encodeURIComponent(searchInput.value)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                signal: controller.signal
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Search request failed');
                }
                return response.json();
            })
            .then(courses => {
                courseTable.innerHTML = '';

                if (courses.length === 0) {
                    courseTable.innerHTML =
                        '<tr><td colspan="7">No courses found.</td></tr>';
                    return;
                }

                courses.forEach(course => {
                    courseTable.innerHTML += `
                        <tr>
                            <td>${course.id}</td>
                            <td>${escapeHtml(course.name)}</td>
                            <td>${course.duration} weeks</td>
                            <td>${course.fee}</td>
                            <td>${escapeHtml(course.difficulty)}</td>
                            <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                            <td>
                                <a href="/courses/${course.id}">View</a> |
                                <a href="/courses/${course.id}/edit">Edit</a>
                            </td>
                        </tr>
                    `;
                });
            })
            .catch(error => {
                if (error.name !== 'AbortError') {
                    console.error('Search error:', error);
                }
            });

        }, 300);
    });

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }
</script>

</body>
</html>
