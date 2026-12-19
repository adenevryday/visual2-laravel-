<!doctype html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Akademik Kampus</title>
<link rel="stylesheet" href="{{ asset('academic.css') }}"></head>
<body><header><h1>Sistem Akademik Kampus</h1><nav>
<a href="/">Beranda</a>
@auth
  <a href="{{ route('dashboard') }}">Dashboard</a>
  @if(auth()->user()->role === 'admin')
    @foreach(['users'=>'Pengguna','courses'=>'Mata kuliah',
      'offerings'=>'Kelas','approvals'=>'Persetujuan'] as $menu=>$label)
      @if(Route::has($menu.'.index'))
        <a href="{{ route($menu.'.index') }}">{{ $label }}</a>
      @endif
    @endforeach
  @endif
  @if(auth()->user()->role === 'mahasiswa')
    @if(Route::has('krs.index'))
      <a href="{{ route('krs.index') }}">KRS</a>
    @endif
    @if(Route::has('khs.index'))
      <a href="{{ route('khs.index') }}">KHS</a>
    @endif
  @endif
  @if(auth()->user()->role === 'dosen' && Route::has('teaching.index'))
    <a href="{{ route('teaching.index') }}">Kelas saya</a>
  @endif
  <span>{{ auth()->user()->name }}</span>
  <form class="inline" method="post" action="{{ route('logout') }}">
    @csrf <button>Keluar</button>
  </form>
@else
  @if(Route::has('login'))<a href="{{ route('login') }}">Login</a>@endif
@endauth
</nav></header><main>
@if(session('success'))<p class="notice">{{ session('success') }}</p>@endif
@if($errors->any())<div class="error"><ul>
  @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
</ul></div>@endif
@yield('content')
</main></body></html>