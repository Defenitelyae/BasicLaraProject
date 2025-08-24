@extends('layout')

@section('content')
<h2>Edit Task</h2>
<form action="{{ route('tasks.update',$task->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" value="{{ $task->title }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ $task->description }}</textarea>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="is_completed" class="form-control">
            <option value="0" {{ !$task->is_completed ? 'selected' : '' }}>Pending</option>
            <option value="1" {{ $task->is_completed ? 'selected' : '' }}>Completed</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection
