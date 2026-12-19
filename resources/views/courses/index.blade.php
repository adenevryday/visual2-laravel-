@extends('layouts.app')
@section('content')
<h2>Mata kuliah</h2>
<form method="post" action="{{ $course->exists
 ? route('courses.update',$course) : route('courses.store') }}">
@csrf @if($course->exists) @method('PUT') @endif
@foreach(['code'=>'Kode','name'=>'Nama','credits'=>'SKS 1-6'] as $f=>$l)
  <label>{{ $l }}<input name="{{ $f }}" required
   value="{{ old($f,$course->$f) }}"></label>
@endforeach
<button>Simpan</button>
<a href="{{ route('courses.index') }}">Form baru</a></form>
<div class="scroll"><table><tr><th>Kode</th><th>Nama</th>
<th>SKS</th><th>Aksi</th></tr>
@foreach($courses as $c)<tr><td>{{ $c->code }}</td>
<td>{{ $c->name }}</td><td>{{ $c->credits }}</td><td>
<a href="{{ route('courses.edit',$c) }}">Edit</a>
<form class="inline" method="post"
 action="{{ route('courses.destroy',$c) }}">
 @csrf @method('DELETE')
 <button onclick="return confirm('Hapus mata kuliah?')">Hapus</button>
</form></td></tr>@endforeach</table></div>
@endsection