
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

<h1>Students</h1>

<a href="{{ route('students.create') }}">Create Student</a>

<br><br>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<input type="text" id="search" placeholder="Search by name or email...">

<br><br>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Date of Birth</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="studentTable">
        @forelse($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ $student->address }}</td>
                <td>{{ $student->date_of_birth }}</td>
                <td>
                    <a href="/students/{{ $student->id }}">View</a> |
                    <a href="/students/{{ $student->id }}/edit">Edit</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">No students found.</td></tr>
        @endforelse
    </tbody>
</table>

<br>

<div id="pagination">
    @if($students->hasPages())
        @for($page = 1; $page <= $students->lastPage(); $page++)
            <button onclick="loadStudents({{ $page }})">{{ $page }}</button>
        @endfor
    @endif
</div>

<script>
    const searchInput = document.getElementById('search');
    const studentTable = document.getElementById('studentTable');
    const pagination = document.getElementById('pagination');

    let debounceTimer;
    let controller;

    function loadStudents(page = 1) {
        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        const params = new URLSearchParams({
            search: searchInput.value,
            page: page
        });

        fetch(`/students?${params}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            signal: controller.signal
        })
        .then(response => {
            if (!response.ok) throw new Error('Request failed');
            return response.json();
        })
        .then(data => {
            studentTable.innerHTML = '';

            if (data.data.length === 0) {
                studentTable.innerHTML =
                    '<tr><td colspan="6">No students found.</td></tr>';
            } else {
                data.data.forEach(student => {
                    studentTable.innerHTML += `
                        <tr>
                            <td>${escapeHtml(student.name)}</td>
                            <td>${escapeHtml(student.email)}</td>
                            <td>${escapeHtml(student.phone)}</td>
                            <td>${escapeHtml(student.address || '')}</td>
                            <td>${escapeHtml(student.date_of_birth || '')}</td>
                            <td>
                                <a href="/students/${student.id}">View</a> |
                                <a href="/students/${student.id}/edit">Edit</a>
                            </td>
                        </tr>
                    `;
                });
            }

            pagination.innerHTML = '';

            for (let i = 1; i <= data.last_page; i++) {
                const button = document.createElement('button');
                button.textContent = i;
                button.disabled = i === data.current_page;
                button.onclick = () => loadStudents(i);
                pagination.appendChild(button);
            }
        })
        .catch(error => {
            if (error.name !== 'AbortError') {
                console.error(error);
            }
        });
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(() => {
            loadStudents(1);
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
