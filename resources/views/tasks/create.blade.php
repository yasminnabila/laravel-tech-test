@extends('layout')

@section('title', 'Add Task for '.$project->name)

@section('content')
<form action="{{ route('projects.tasks.store', $project) }}" method="POST">
    @csrf

    <div>
        <label>Title</label><br>
        <input type="text" name="title" value="{{ old('title') }}">
    </div>

    <div>
        <label>Description</label><br>
        <textarea name="description">{{ old('description') }}</textarea>
    </div>

    <div>
        <label>Priority</label><br>
        <select name="priority">
            <option value="1">Low</option>
            <option value="2">Medium</option>
            <option value="3">High</option>
        </select>
    </div>

    <div>
        <label>Deadline</label><br>
        <input type="date" name="deadline" value="{{ old('deadline') }}">
    </div>

    <div>
        <label>Status</label><br>
        <select name="status">
            <option value="1">Todo</option>
            <option value="2">Doing</option>
            <option value="3">Review</option>
            <option value="4">Done</option>
        </select>
    </div>

    <br>
    <button type="submit">Save</button>
</form>
@endsection
