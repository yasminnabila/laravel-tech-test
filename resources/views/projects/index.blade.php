@extends('layout')

@section('title', 'Projects')

@section('content')
    <a href="{{ route('projects.create') }}">+ Add Project</a>
    <br><br>

    @php
        $statusProject = [
            1 => 'Planning',
            2 => 'On Progress',
            3 => 'Done',
        ];

        $statusTask = [
            1 => 'Todo',
            2 => 'Doing',
            3 => 'Review',
            4 => 'Done',
        ];
    @endphp

    <table border="1" cellpadding="6">
        <tr>
            <th>Name</th>
            <th>Status</th>
            <th>Total Tasks</th>     
            <th>Tasks Done</th>      
            <th>Tasks by Status</th>
            <th>Progress (%)</th>
            <th>Actions</th>
        </tr>

        @foreach ($projects as $project)
            @php
                $byStatus = $tasksByStatus[$project->id] ?? collect();
            @endphp

            <tr>
                <td>{{ $project->name }}</td>

                <td>{{ $statusProject[$project->status] ?? $project->status }}</td>

                <td>{{ $project->tasks_count }}</td>

                <td>{{ $project->tasks_done_count }}</td>

                <td>
                    @forelse ($byStatus as $row)
                        {{ $statusTask[$row->status] ?? $row->status }}:
                        {{ $row->total }}<br>
                    @empty
                        -
                    @endforelse
                </td>

                <td>
                    @if ($project->tasks_count > 0)
                        {{ round(($project->tasks_done_count / $project->tasks_count) * 100) }}%
                    @else
                        0%
                    @endif
                </td>

                <td>
                    <a href="{{ route('projects.tasks.index', $project) }}">Tasks</a> |
                    <a href="{{ route('projects.edit', $project) }}">Edit</a> |
                    <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete this?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    <br><br>
        <h3>Task Done Per Month</h3>

        <table border="1" cellpadding="6">
            <tr>
                <th>Month</th>
                <th>Total Done</th>
            </tr>

            @foreach ($tasksDonePerMonth as $row)
                <tr>
                    <td>{{ $row->month }}</td>
                    <td>{{ $row->total }}</td>
                </tr>
            @endforeach
        </table>
@endsection
