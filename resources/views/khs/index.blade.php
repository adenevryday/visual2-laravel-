@extends('layouts.app')
@section('content')
<h2>Kartu Hasil Studi</h2>
<p>{{ auth()->user()->student_no }} - {{ auth()->user()->name }}</p>
<form class="no-print" method="get" action="{{ route('khs.index') }}">
<label>Periode<select name="period">
@foreach($periods as $p)<option @selected($p===$period)>
{{ $p }}</option>@endforeach</select></label>
<button>Tampilkan</button></form>
<p>Periode: {{ $period }}</p>
<div class="scroll"><table><tr><th>Kode</th><th>Mata kuliah</th>
<th>SKS</th><th>Angka</th><th>Huruf</th><th>Bobot</th></tr>
@forelse($rows as $e)<tr><td>{{ $e->course_code }}</td>
<td>{{ $e->course_name }}</td><td>{{ $e->credits }}</td>
<td>{{ $e->grade->final_score }}</td><td>{{ $e->grade->letter }}</td>
<td>{{ $e->grade->point }}</td></tr>
@empty<tr><td colspan="6">Belum ada nilai publik.</td></tr>@endforelse
</table></div>
<p>SKS approved: {{ $approvedCredits }}. SKS bernilai: {{ $credits }}. IPS:
{{ $ips === null ? '-' : number_format($ips,2) }}</p>
@if($remaining)<p class="notice">Hasil sementara: {{ $remaining }}
mata kuliah approved belum memiliki nilai publik.</p>@endif
<button class="no-print" onclick="window.print()">Cetak / simpan PDF</button>
@endsection