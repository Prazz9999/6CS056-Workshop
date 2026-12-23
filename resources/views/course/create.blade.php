<!DOCTYPE html>
<html>
<head>
    <title>Create Course</title>
</head>
<body>

    <h1>Create New Course</h1>

    @if ($errors->any())
        <div>
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/courses" method="POST">
        @csrf

        <label>Course Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}">
        <br><br>

        <label>Description:</label><br>
        <textarea name="description">{{ old('description') }}</textarea>
        <br><br>

        <label>Duration (weeks):</label><br>
        <input type="number" name="duration" value="{{ old('duration') }}">
        <br><br>

        <label>Fee:</label><br>
        <input type="number" step="0.01" name="fee" value="{{ old('fee') }}">
        <br><br>

        <label>Difficulty:</label><br>
        <select name="difficulty">
            <option value="">Select Difficulty</option>
            <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>
        <br><br>

        <label>
            <input type="checkbox" name="is_active" value="1"
                {{ old('is_active') ? 'checked' : '' }}>
            Active Course
        </label>
        <br><br>

        <button type="submit">Create Course</button>

    </form>

    <br>

    <a href="/courses">Back to Courses</a>

</body>
</html>
