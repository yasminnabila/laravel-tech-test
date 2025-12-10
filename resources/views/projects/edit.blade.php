@extends('layout')

@section('title', 'Edit Project')

@section('content')
<form action="{{ route('projects.update', $project) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Name</label><br>
        <input type="text" name="name" value="{{ old('name', $project->name) }}">
    </div>

    <div>
        <label>Start Date</label><br>
        <input type="date" name="start_date" value="{{ $project->start_date }}">
    </div>

    <div>
        <label>End Date</label><br>
        <input type="date" name="end_date" value="{{ $project->end_date }}">
    </div>

    <div>
        <label>Status</label><br>
        <select name="status">
            <option value="1" @selected($project->status == 1)>Planning</option>
            <option value="2" @selected($project->status == 2)>On Progress</option>
            <option value="3" @selected($project->status == 3)>Done</option>
        </select>
    </div>

    <br>
    <button type="submit">Update</button>
</form>
@endsection
