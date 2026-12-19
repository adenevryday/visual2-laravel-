@extends('layouts.app')
@section('content')
<h2>KRS {{ config('academic.period') }}</h2>
<p>Batas: {{ config('academic.max_credits') }} SKS.
Pending dan approved memakai kuota. Rejected tidak memakai kuota.</p>
<form method="post" action="{{ route('krs.store') }}">@csrf
<label>Pilih kelas<select name="offering_id" required>
@foreach($offerings as $o)<option value="{{ $o->id }}">
{{ $o->course->name }} / {{ $o->class_name }} / {{ $o->lecturer->name }}
/ {{ $o->credits }} SKS / hari {{ $o->day }}
{{ $o->starts_at }}-{{ $o->ends_at }}</option>@endforeach
</select></label><button>Tambah KRS</button></form>
<div class="scroll"><table><tr><th>Mata kuliah</th><th>SKS</th>
<th>Status</th><th>Alasan</th><th>Aksi</th></tr>
@foreach($krs as $e)<tr><td>{{ $e->course_name }}</td>
<td>{{ $e->credits }}</td><td>{{ $e->status }}</td>
<td>{{ $e->reason }}</td><td>
@if(in_array($e->status,['pending','rejected']))
<form method="post" action="{{ route('krs.destroy',$e) }}">
@csrf @method('DELETE')<button>Hapus</button></form>@endif
</td></tr>@endforeach</table></div>
<p>Total aktif: {{ $krs->whereIn('status',['pending','approved'])
 ->sum('credits') }} SKS</p>
@endsection