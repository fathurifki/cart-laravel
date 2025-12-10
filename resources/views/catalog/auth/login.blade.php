@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="content-card">
            <form action="{{ route("catalog.auth.login") }}" method="POST">
                @csrf
                <div>
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}"/>
                </div>
                <div>
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required/>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top: 14px;">Login</button>
            </form>
    </div>
@endsection