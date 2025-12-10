@extends('layouts.app')

@section('title', 'Edit Todo')

@section('content')
    <h1>EDIT TODO</h1>

    <form action="{{ route('todos.update', $todo->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Title *</label>
            <input type="next" name="title" id="title" value="{{ old('title', $todo->title) }}" required/>
            @error('title')
                <div style="color: red; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description">{{ old('description', $todo->description) }}</textarea>
            @error('description')
                <div style="color: red; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="completed" value="1" {{ $todo->completed ? 'checked' : ''}}/>
                Completed
            </label>
        </div>

                
        <button type="submit" class="btn btn-primary">Update Todo</button>
        <a href="{{ route('todos.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection