@extends('layout')

@section('title', 'Create Project')

@section('content')
<form action="{{ route('projects.store') }}" method="POST">
    @csrf

    <div>
        <label>Name</label><br>
        <input type="text" name="name" value="{{ old('name') }}">
    </div>

    <div>
        <label>Start Date</label><br>
        <input type="date" name="start_date">
    </div>

    <div>
        <label>End Date</label><br>
        <input type="date" name="end_date">
    </div>

    <div>
        <label>Status</label><br>
        <select name="status">
            <option value="1">Planning</option>
            <option value="2">On Progress</option>
            <option value="3">Done</option>
        </select>
    </div>

    <br>
    <button type="submit">Save</button>
</form>
@endsection
