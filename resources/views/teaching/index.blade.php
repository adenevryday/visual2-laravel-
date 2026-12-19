@extends('layouts.app')
@section('content')
<h2>Kelas yang saya ampu</h2>
@forelse($classes as $o)
<p><a href="{{ route('teaching.show',$o) }}">
{{ $o->period }} - {{ $o->course->name }} / {{ $o->class_name }}
</a></p>
@empty<p>Belum ada kelas untuk akun ini.</p>@endforelse
@endsection