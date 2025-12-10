@extends('layouts.app')

@section('content')
    <h1>Create Todos</h1>

    <form action="{{ route("todos.store") }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Title *</label>
            <input type="text" name="title" id="title" value={{ old("title") }} required/>
            @error('title')
            <div style="color: red; margin-top: 5px;">{{ $message }}</div>
        @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description">{{ old('description') }}</textarea>
            @error('description')
                <div style="color: red; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Create Todo</button>
        <a href="{{ route('todos.index') }}" class="btn btn-secondary">Cancel</a>
    </form>

@endsection