
<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>

    <h1>Students</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="/student/create">Create New Student</a>

    <br><br>

    @if($students->count() > 0)

        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>

            @foreach($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>
                        <a href="/students/{{ $student->id }}">View</a>

                        |

                        <a href="/students/{{ $student->id }}/edit">Edit</a>

                        |

                        <form action="/students/{{ $student->id }}"
                              method="POST"
                              style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this student?')">
                                Delete
                            </button>

                        </form>
                    </td>
                </tr>
            @endforeach

        </table>

    @else

        <p>No students found.</p>

    @endif

</body>
</html>
