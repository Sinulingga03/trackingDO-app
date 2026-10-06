@extends('layouts.app')
@section('title', 'Ubah password')
@section('content')
  <h2>Ubah password</h2>
  <div class="formbox" style="max-width:420px">
    @if ($errors->any())
      <div class="alert err"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <form method="post" action="{{ route('password.update') }}">
      @csrf
      @method('PUT')
      <div class="grid">
        <div class="full"><label>Password lama</label><input type="password" name="current_password" required autocomplete="current-password" autofocus></div>
        <div class="full"><label>Password baru (minimal 8 karakter)</label><input type="password" name="password" required minlength="8" autocomplete="new-password"></div>
        <div class="full"><label>Ulangi password baru</label><input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></div>
      </div>
      <div style="margin-top:18px;display:flex;gap:8px">
        <button type="submit" class="btn green">Simpan password</button>
        <a class="btn light" href="{{ route('tracking') }}">Batal</a>
      </div>
    </form>
  </div>
@endsection
