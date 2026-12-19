@extends('layouts.app')
@section('content')
<h2>Nilai {{ $offering->course->name }} / {{ $offering->class_name }}</h2>
<p>Contoh: tugas 30%, UTS 30%, UAS 40%.</p>
@forelse($rows as $e)
<h3>{{ $e->student->student_no }} - {{ $e->student->name }}</h3>
<form method="post" action="{{ route('grades.store',$e) }}">@csrf
<div class="grid">
@foreach(['assignment'=>'Tugas','midterm'=>'UTS','final_exam'=>'UAS']
 as $field=>$label)
<label>{{ $label }}<input type="number" name="{{ $field }}"
 min="0" max="100" step="0.01" required
 value="{{ $e->grade?->$field }}"></label>
@endforeach</div>
<label><input style="width:auto" type="checkbox" name="published"
 value="1" @checked($e->grade?->published)> Publikasikan ke KHS</label>
<button>Simpan nilai mahasiswa ini</button>
@if($e->grade)<p>Hasil: {{ $e->grade->final_score }} /
{{ $e->grade->letter }}. Publik: {{ $e->grade->published ? 'Ya' : 'Belum' }}
</p>@endif
</form><hr>
@empty<p>Belum ada KRS approved pada kelas ini.</p>@endforelse
@endsection