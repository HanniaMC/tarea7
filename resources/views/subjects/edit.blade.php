<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Subject</title>
</head>
<body>
    <h1>Edit Subject</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('subjects.update', $subject) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Subject Name:</label><br>
        <input type="text" name="name" value="{{ old('name', $subject->name) }}"><br><br>

        <label>Teacher:</label><br>
        <input type="text" name="teacher" value="{{ old('teacher', $subject->teacher) }}"><br><br>

        <label>Semester:</label><br>
        <input type="text" name="semester" value="{{ old('semester', $subject->semester) }}"><br><br>

        <button type="submit">Update</button>
    </form>

    <br>
    <a href="{{ route('subjects.index') }}">Back</a>
</body>
</html>