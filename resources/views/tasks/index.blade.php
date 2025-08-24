@extends('layout')

@section('content')
<a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">+ New Task</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    @foreach ($tasks as $task)
    <tr>
        <td>{{ $task->id }}</td>
        <td>{{ $task->title }}</td>
        <td>{{ $task->description }}</td>
        <td>{{ $task->is_completed ? 'Completed' : 'Pending' }}</td>
        <td>
            <a href="{{ route('tasks.edit',$task->id) }}" class="btn btn-warning btn-sm">Edit</a>
          <form action="{{ route('tasks.destroy',$task->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm d-flex align-items-center gap-1"
                onclick="return confirm('Are you sure about that?')">
                <img src="{{ asset('image/Confirm.jpg') }}" alt="Meme" width="20" height="20">
                Delete
            </button>
        </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
