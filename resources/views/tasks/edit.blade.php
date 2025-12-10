@extends('layout')

@section('title', 'Edit Task')

@section('content')
<form action="{{ route('tasks.update', $task) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Title</label><br>
        <input type="text" name="title" value="{{ old('title', $task->title) }}">
    </div>

    <div>
        <label>Description</label><br>
        <textarea name="description">{{ old('description', $task->description) }}</textarea>
    </div>

    <div>
        <label>Priority</label><br>
        <select name="priority">
            <option value="1" @selected($task->priority == 1)>Low</option>
            <option value="2" @selected($task->priority == 2)>Medium</option>
            <option value="3" @selected($task->priority == 3)>High</option>
        </select>
    </div>

    <div>
        <label>Deadline</label><br>
        <input type="date" name="deadline" value="{{ $task->deadline }}">
    </div>

    <div>
        <label>Status</label><br>
        <select name="status">
            <option value="1" @selected($task->status == 1)>Todo</option>
            <option value="2" @selected($task->status == 2)>Doing</option>
            <option value="3" @selected($task->status == 3)>Review</option>
            <option value="4" @selected($task->status == 4)>Done</option>
        </select>
    </div>

    <br>
    <button type="submit">Update</button>
</form>
@endsection
