@extends('layouts.app')
@section('content')
<h2>Login</h2>
<form method="post" action="{{ route('login.submit') }}">
@csrf
<label>Email <input name="email" type="email" required
 value="{{ old('email') }}" autocomplete="username"></label>
<label>Password <input name="password" type="password" required
 autocomplete="current-password"></label>
<button>Masuk</button>
</form>
@endsection