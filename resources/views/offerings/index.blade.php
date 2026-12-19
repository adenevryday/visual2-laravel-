@extends('layouts.app')
@section('content')
<h2>Penawaran {{ config('academic.period') }}</h2>
<p>Jadwal tidak diubah setelah diterbitkan pada proyek dasar ini.</p>
<form method="post" action="{{ route('offerings.store') }}">@csrf
<label>Mata kuliah<select name="course_id" required>
@foreach($courses as $c)<option value="{{ $c->id }}">
{{ $c->code }} - {{ $c->name }} ({{ $c->credits }} SKS)
</option>@endforeach</select></label>
<label>Dosen<select name="lecturer_id" required>
@foreach($lecturers as $d)<option value="{{ $d->id }}">
{{ $d->name }}</option>@endforeach</select></label>
<label>Nama kelas<input name="class_name" required value="A"></label>
<label>Kapasitas<input type="number" name="capacity" value="30"></label>
<label>Hari (1 Senin sampai 7 Minggu)
<input type="number" name="day" value="6"></label>
<label>Mulai<input type="time" name="starts_at" required></label>
<label>Selesai<input type="time" name="ends_at" required></label>
<button>Terbitkan kelas</button></form>
<div class="scroll"><table><tr><th>Periode</th><th>Kelas</th>
<th>Dosen</th><th>Jadwal</th><th>SKS/Kuota</th></tr>
@foreach($offerings as $o)<tr><td>{{ $o->period }}</td>
<td>{{ $o->course->name }} / {{ $o->class_name }}</td>
<td>{{ $o->lecturer->name }}</td><td>Hari {{ $o->day }}
{{ $o->starts_at }} - {{ $o->ends_at }}</td>
<td>{{ $o->credits }} / {{ $o->capacity }}</td></tr>@endforeach
</table></div>
@endsection