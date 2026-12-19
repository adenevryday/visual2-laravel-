@extends('layouts.app')
@section('content')
<h2>Dashboard {{ auth()->user()->role }}</h2>
<p>Periode aktif: {{ config('academic.period') }}</p>
<div class="grid">@foreach($stats as $label=>$value)
<section><h3>{{ $label }}</h3><p>{{ $value }}</p></section>
@endforeach</div>
<p>Gunakan menu sesuai peran. Pengujian akses dilakukan pada pertemuan 10.</p>
@endsection