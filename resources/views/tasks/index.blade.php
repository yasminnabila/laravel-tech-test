@extends('layout')

@section('title', 'Tasks for '.$project->name)

@section('content')
<a href="{{ route('projects.index') }}">← Back to Projects</a>
<br><br>

<a href="{{ route('projects.tasks.create', $project) }}">+ Add Task</a>
<br><br>

<table border="1" cellpadding="6">
    <tr>
        <th>Title</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Deadline</th>
        <th>Actions</th>
    </tr>

    @foreach ($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>{{ $task->priority }}</td>
            <td>{{ $task->status }}</td>
            <td>{{ $task->deadline }}</td>
            <td>
                <a href="{{ route('tasks.edit', $task) }}">Edit</a> |
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete this task?')">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endsection
