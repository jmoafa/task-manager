
<!doctype html>
<html lang="ar" dir="rtl" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'إدارة المهام' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Bootstrap RTL عبر CDN (يمكن استخدام نسخة RTL أو عادية) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5s/bootstrap.min.css
    <style>
        body { background:#f8f9fa; }
        .navbar { margin-bottom: 20px; }
        .due-soon { border-left: 4px solid #ffc107; }
        .due-over { border-left: 4px solid #dc3545; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
    <div class="container">
        {{ url(Task Manager</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="nav" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-center">
                @auth
                    <li class="nav-item">{{ route(مهامي</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('tasks.trash')lass="nav-item">
                        <button id="themeToggle" class="btn btn-sm btn-outline-light">🌙/☀️</button>
                    </li>
                    <li class="nav-item ms-2">
                        {{ route(@csrf
                            <button class="btn btn-link nav-link">تسجيل الخروج</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login')        <li class="nav-item">{{ route(إنشاء حساب</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any())
      <div class="alert alert-danger">
        <strong>حدثت أخطاء:</strong>
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    {{ $slot ?? '' }}
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.jsript>
  const root = document.documentElement;
  const tgl  = document.getElementById('themeToggle');
  const saved = localStorage.getItem('theme') || 'light';
  root.setAttribute('data-bs-theme', saved);
  if (tgl) tgl.onclick = () => {
    const now = root.getAttribute('data-bs-theme') === 'light' ? 'dark' : 'light';
    root.setAttribute('data-bs-theme', now);
    localStorage.setItem('theme', now);
  };
</script>
</body>
</html>
