@extends('layouts.app')
@section('content')
<h2>Akun dosen dan mahasiswa</h2>
<p>Role dan identitas tidak diubah setelah akun dipakai transaksi.</p>
<form method="post" action="{{ route('users.store') }}">@csrf
@foreach(['name'=>'Nama','email'=>'Email','student_no'=>'NIM mahasiswa',
 'staff_no'=>'NIDN dosen'] as $field=>$label)
  <label>{{ $label }}<input name="{{ $field }}"
   value="{{ old($field) }}"></label>
@endforeach
<label>Role<select name="role">
@foreach(['mahasiswa','dosen'] as $role)
  <option value="{{ $role }}" @selected(old('role')===$role)>
   {{ $role }}</option>
@endforeach
</select></label>
<label>Password<input type="password" name="password" required></label>
<label>Ulangi password<input type="password"
 name="password_confirmation" required></label>
<button>Buat akun</button></form>
<div class="scroll"><table><tr><th>Nama</th><th>Email</th>
<th>Role</th><th>Nomor</th></tr>
@foreach($users as $user)<tr><td>{{ $user->name }}</td>
<td>{{ $user->email }}</td><td>{{ $user->role }}</td>
<td>{{ $user->student_no ?? $user->staff_no }}</td></tr>@endforeach
</table></div>
@endsection