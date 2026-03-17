<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Activity</title>
</head>
<body>
    <h1>Edit Activity</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('activities.update', $activity) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Subject:</label><br>
        <select name="subject_id">
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}" {{ $activity->subject_id == $subject->id ? 'selected' : '' }}>
                    {{ $subject->name }}
                </option>
            @endforeach
        </select><br><br>

        <label>Type:</label><br>
        <input type="text" name="type" value="{{ old('type', $activity->type) }}"><br><br>

        <label>Grade:</label><br>
        <input type="number" step="0.01" name="grade" value="{{ old('grade', $activity->grade) }}"><br><br>

        <label>Date:</label><br>
        <input type="date" name="date" value="{{ old('date', $activity->date) }}"><br><br>

        <label>Notes:</label><br>
        <textarea name="notes">{{ old('notes', $activity->notes) }}</textarea><br><br>

        <button type="submit">Update</button>
    </form>

    <br>
    <a href="{{ route('subjects.index') }}">Back</a>
</body>
</html>