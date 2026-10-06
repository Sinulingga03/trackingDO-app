@extends('layouts.app')
@section('title', 'Kelola user')
@section('content')
  <div class="toolbar">
    <h2 style="margin:0">Kelola user</h2>
    <a class="btn green" href="{{ route('users.create') }}">+ Tambah user</a>
  </div>

  @if ($errors->any())
    <div class="alert err"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <div class="wrap">
    <table style="min-width:700px">
      <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Dibuat</th><th>Aksi</th></tr></thead>
      <tbody>
      @foreach ($users as $u)
        <tr>
          <td>{{ $u->name }} @if ($u->is(auth()->user()))<small style="color:#6b7280">(kamu)</small>@endif</td>
          <td>{{ $u->email }}</td>
          <td><span class="badge COMPLETE">{{ $u->role }}</span></td>
          <td>{{ $u->created_at?->format('d/m/Y') }}</td>
          <td>
            <div class="actions">
              <a class="btn sm" href="{{ route('users.edit', $u) }}">Edit</a>
              @unless ($u->is(auth()->user()))
                <form method="post" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus user {{ $u->email }}? Tindakan ini tidak bisa dibatalkan.')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn sm red">Hapus</button>
                </form>
              @endunless
            </div>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>

  <div class="formbox" style="margin-top:16px">
    <b>Hak akses tiap role</b>
    <ul style="margin-bottom:0">
      @foreach ($roles as $r => $desc)<li><b>{{ $r }}</b>: {{ explode(': ', $desc, 2)[1] ?? $desc }}</li>@endforeach
    </ul>
  </div>
@endsection
