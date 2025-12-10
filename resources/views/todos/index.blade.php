@extends('layouts.app')

@section('title', 'All Todos')

@section('content')
    <h1>Testing Todos</h1>

    <a href="{{ route('todos.create') }}">Create New Todo</a>

    <div>
        @forelse($todos as $todo)
            <div class="todo-item">
                <div>
                 {{ $todo->title }}
                </div>
                @if($todo->description)
                    <div>
                        {{ $todo->description }}
                    </div>
                @endif
                <div style="color: #999; font-size:12px; margin-top:5px;">
                    Created: {{ $todo->created_at->format('M d, Y H:i') }}
                </div>
                <div class="todo-actions">
                    <a href="{{ route('todos.show', $todo->id) }}" class="btn btn-secondary">View</a>
                    <a href="{{ route('todos.edit', $todo->id) }}"class="btn btn-primary">Edit</a>
                    <form action="{{ route('todos.toggle', $todo->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="toggle" value="1">
                        <button type="submit" class="btn btn-success">
                            {{ $todo->completed ? 'Mark Incomplete' : 'Mark Complete' }}
                        </button>
                    </form>
                    <form action="{{ route('todos.destroy', $todo->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p>No todos found. <a href="{{ route('todos.create') }}">Create your first todo!</a></p>
        @endforelse
    </div>
@endsection