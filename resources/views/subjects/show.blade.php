<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject Details</title>
</head>
<body>
    <h1>Subject Details</h1>

    <p><strong>Name:</strong> {{ $subject->name }}</p>
    <p><strong>Teacher:</strong> {{ $subject->teacher }}</p>
    <p><strong>Semester:</strong> {{ $subject->semester }}</p>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('activities.create') }}">Add New Activity</a>
    <br><br>
    <a href="{{ route('subjects.index') }}">Back</a>

    <h2>Activities</h2>

    @if($subject->activities->count() > 0)
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Type</th>
                    <th>Grade</th>
                    <th>Date</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subject->activities as $activity)
                    <tr>
                        <td>{{ $activity->id }}</td>
                        <td>{{ $activity->type }}</td>
                        <td>{{ $activity->grade }}</td>
                        <td>{{ $activity->date }}</td>
                        <td>{{ $activity->notes }}</td>
                        <td>
                            <a href="{{ route('activities.edit', $activity) }}">Edit</a>

                            <form action="{{ route('activities.destroy', $activity) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No activities yet.</p>
    @endif
</body>
</html>