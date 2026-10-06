@extends('layouts.app')
@php
  $baru = !$user->exists;
  $isSelf = !$baru && $user->is(auth()->user());
@endphp
@section('title', $baru ? 'Tambah user' : 'Edit user')
@section('content')
  <h2>{{ $baru ? 'Tambah user' : 'Edit user' }}</h2>
  <div class="formbox" style="max-width:520px">
    @if ($errors->any())
      <div class="alert err"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form method="post" action="{{ $baru ? route('users.store') : route('users.update', $user) }}">
      @csrf
      @unless ($baru) @method('PUT') @endunless

      <div class="grid">
        <div class="full"><label>Nama *</label><input name="name" value="{{ old('name', $user->name) }}" required></div>
        <div class="full"><label>Email *</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required></div>

        <div class="full">
          <label>Role *</label>
          @if ($isSelf)
            <input value="{{ $user->role }}" disabled>
            <small style="color:#6b7280">Role akun yang sedang kamu pakai tidak bisa diubah sendiri.</small>
          @else
            <select name="role" required>
              @foreach ($roles as $r => $desc)
                <option value="{{ $r }}" {{ old('role', $user->role) === $r ? 'selected' : '' }}>{{ $desc }}</option>
              @endforeach
            </select>
          @endif
        </div>

        <div class="full">
          <label>{{ $baru ? 'Password * (minimal 8 karakter)' : 'Password baru (kosongkan kalau tidak diganti)' }}</label>
          <input type="password" name="password" minlength="8" autocomplete="new-password" {{ $baru ? 'required' : '' }}>
        </div>
        <div class="full">
          <label>Ulangi password</label>
          <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" {{ $baru ? 'required' : '' }}>
        </div>
      </div>

      <div style="margin-top:18px;display:flex;gap:8px">
        <button type="submit" class="btn green">Simpan</button>
        <a class="btn light" href="{{ route('users.index') }}">Batal</a>
      </div>
    </form>
  </div>
@endsection
