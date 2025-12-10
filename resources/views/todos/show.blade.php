@extends('layouts.app')

@section('title', 'View Todo')

@section('content')
    <h1>Todo Details</h1>
    
    <div style="margin: 20px 0;">
        <div style="font-size: 24px; font-weight: bold; margin-bottom: 10px;">
            {{ $todo->title }}
        </div>
        
        @if($todo->description)
            <div style="margin: 15px 0; padding: 15px; background: #f9f9f9; border-radius: 5px;">
                {{ $todo->description }}
            </div>
        @endif
        
        <div style="margin: 15px 0;">
            <strong>Status:</strong> 
            <span style="color: {{ $todo->completed ? 'green' : 'orange' }};">
                {{ $todo->completed ? 'Completed' : 'Pending' }}
            </span>
        </div>
        
        <div style="color: #666; font-size: 14px;">
            Created: {{ $todo->created_at->format('F d, Y \a\t H:i') }}
        </div>
    </div>
    
    <div>
        <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('todos.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
@endsection