<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Tracking DO')</title>
<style>
  *{box-sizing:border-box}
  body{font-family:system-ui,Segoe UI,Arial,sans-serif;margin:0;background:#f4f6f9;color:#1f2937;font-size:14px}
  header{background:#1e3a5f;color:#fff;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
  header h1{margin:0;font-size:20px}
  header a{color:#fff;text-decoration:none}
  header .me{display:flex;gap:10px;align-items:center;font-size:13px}
  header .me form{margin:0}
  main{padding:20px 24px}
  .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:8px;flex-wrap:wrap}
  .cards{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:16px}
  .card{background:#fff;border-radius:8px;padding:12px 18px;min-width:140px;box-shadow:0 1px 3px rgba(0,0,0,.08);text-decoration:none;color:inherit;border:2px solid transparent}
  .card.on{border-color:#1e3a5f}
  .card b{display:block;font-size:22px}
  .card span{color:#6b7280;font-size:12px}
  form.filter{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
  form.filter input,form.filter select{padding:8px;border:1px solid #d1d5db;border-radius:6px;background:#fff}
  form.filter input[name=q]{min-width:240px}
  button,.btn{padding:8px 14px;border:0;border-radius:6px;background:#1e3a5f;color:#fff;cursor:pointer;text-decoration:none;font-size:14px;display:inline-block}
  .btn.light{background:#e5e7eb;color:#1f2937}
  .btn.green{background:#15803d}
  .btn.red{background:#b91c1c}
  .btn.sm{padding:4px 10px;font-size:12px}
  .wrap{overflow-x:auto;background:#fff;border-radius:8px;box-shadow:0 1px 3px rgba(0,0,0,.08)}
  table{border-collapse:collapse;width:100%;min-width:1300px}
  th,td{padding:8px 10px;text-align:left;border-bottom:1px solid #eef0f3;vertical-align:top}
  th{background:#f9fafb;font-size:12px;text-transform:uppercase;color:#6b7280}
  .badge{display:inline-block;padding:2px 8px;border-radius:999px;font-size:12px;font-weight:600}
  .DELIVERED{background:#dcfce7;color:#166534}
  .COMPLETE{background:#dbeafe;color:#1e40af}
  .INPROGRESS,.PARTIAL{background:#fef3c7;color:#92400e}
  .BELUM{background:#f3f4f6;color:#6b7280}
  .BELUM_KIRIM{background:#f3f4f6;color:#6b7280}
  .MENUNGGU_TTD{background:#fef3c7;color:#92400e}
  .TTD{background:#e0e7ff;color:#3730a3}
  .DI_FINANCE{background:#ffedd5;color:#9a3412}
  .DIINVOICE{background:#dcfce7;color:#166534}
  .pager{display:flex;gap:8px;align-items:center;margin-top:14px}
  .alert{padding:10px 14px;border-radius:6px;margin-bottom:16px}
  .alert.ok{background:#dcfce7;color:#166534}
  .alert.err{background:#fee2e2;color:#991b1b}
  .alert.err ul{margin:0;padding-left:18px}
  .actions{display:flex;gap:6px;white-space:nowrap}
  .actions form{margin:0}
  .formbox{background:#fff;border-radius:8px;padding:20px;max-width:900px;box-shadow:0 1px 3px rgba(0,0,0,.08)}
  .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}
  .grid .full{grid-column:1/-1}
  label{display:block;font-size:12px;color:#6b7280;margin-bottom:4px}
  .grid input,.grid textarea,.grid select{width:100%;padding:8px;border:1px solid #d1d5db;border-radius:6px;background:#fff;font:inherit}
  .grid .invalid{border-color:#dc2626}
  .login{max-width:360px;margin:60px auto}
</style>
</head>
<body>
<header>
  <h1><a href="{{ route('tracking') }}">TRACKING DO TIP</a></h1>
  @auth
    <div class="me">
      <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
      <a href="{{ route('password.edit') }}" class="btn sm light">Ubah password</a>
      @if (auth()->user()->role === 'admin')
        <a href="{{ route('users.index') }}" class="btn sm light">Kelola user</a>
      @endif
      <form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="btn sm light">Keluar</button></form>
    </div>
  @endauth
</header>
<main>
  @if (session('ok'))<div class="alert ok">{{ session('ok') }}</div>@endif
  @yield('content')
</main>
</body>
</html>
