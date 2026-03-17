<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Subject</title>
</head>
<body>
    <h1>Create Subject</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('subjects.store') }}" method="POST">
        @csrf

        <label>Subject Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}"><br><br>

        <label>Teacher:</label><br>
        <input type="text" name="teacher" value="{{ old('teacher') }}"><br><br>

        <label>Semester:</label><br>
        <input type="text" name="semester" value="{{ old('semester') }}"><br><br>

        <button type="submit">Save</button>
    </form>

    <br>
    <a href="{{ route('subjects.index') }}">Back</a>
</body>
</html>