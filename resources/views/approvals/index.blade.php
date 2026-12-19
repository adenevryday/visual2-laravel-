@extends('layouts.app')
@section('content')
<h2>Persetujuan KRS per mata kuliah</h2>
@forelse($rows as $e)
<h3>{{ $e->student->student_no }} - {{ $e->student->name }}</h3>
<p>{{ $e->course_name }} / kelas {{ $e->offering->class_name }} /
{{ $e->credits }} SKS</p>
<form method="post" action="{{ route('approvals.update',$e) }}">
@csrf @method('PUT')
<select name="status"><option value="approved">Setujui</option>
<option value="rejected">Tolak</option></select>
<label>Alasan jika ditolak<input name="reason" maxlength="255"></label>
<button>Simpan keputusan</button></form><hr>
@empty<p>Tidak ada KRS pending.</p>@endforelse
@endsection