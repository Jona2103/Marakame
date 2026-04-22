<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') | Instituto Marakame</title>

  <!-- Bootstrap 5 + FontAwesome + Chart.js -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
  @stack('styles')
</head>
<body>
  <!-- Sidebar -->
  @include('layouts.sidebar')

  <!-- Main Content -->
  <div class="main-content">
    <!-- Top Navbar -->
    <nav class="top-navbar">
      <div class="d-flex align-items-center gap-3">
        <button class="toggle-btn" id="sidebarToggle">
          <i class="fas fa-bars"></i>
        </button>
        <span class="page-title">@yield('page-title', 'Dashboard')</span>
      </div>
      <div class="navbar-actions">
        <button class="nav-action-btn" title="Buscar">
          <i class="fas fa-search"></i>
        </button>
        <button class="nav-action-btn" title="Notificaciones">
          <i class="fas fa-bell"></i>
          <span class="notification-dot"></span>
        </button>
        <div class="dropdown">
          <button class="nav-action-btn dropdown-toggle" data-bs-toggle="dropdown" style="width:auto;padding:4px 10px;">
            <i class="fas fa-user-circle me-1"></i>
            <span class="d-none d-md-inline" style="font-size:13px;">{{ Auth::user()->name }}</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i>Perfil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Page Content -->
    <div class="page-content">
      <!-- Flash Messages -->
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif
      @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-triangle me-2"></i><strong>Errores de validación:</strong>
          <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      @yield('content')
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')

  <script>
    (function () {
      const sidebar  = document.querySelector('.sidebar');
      const toggleBtn = document.getElementById('sidebarToggle');

      // Overlay para cerrar el sidebar en mobile al hacer click fuera
      const overlay = document.createElement('div');
      overlay.id = 'sidebarOverlay';
      overlay.style.cssText = 'display:none;position:fixed;inset:0;z-index:1049;background:rgba(0,0,0,0.45);';
      document.body.appendChild(overlay);

      function isMobile() { return window.innerWidth <= 992; }

      function openMobile()  { sidebar.classList.add('mobile-open');  overlay.style.display = 'block'; }
      function closeMobile() { sidebar.classList.remove('mobile-open'); overlay.style.display = 'none'; }

      toggleBtn?.addEventListener('click', function () {
        if (isMobile()) {
          sidebar.classList.contains('mobile-open') ? closeMobile() : openMobile();
        } else {
          sidebar.classList.toggle('collapsed');
        }
      });

      overlay.addEventListener('click', closeMobile);

      // Al cambiar de tamaño, limpiar clases incorrectas
      window.addEventListener('resize', function () {
        if (!isMobile()) {
          closeMobile();
        } else {
          sidebar.classList.remove('collapsed');
        }
      });
    })();
  </script>
</body>
</html>
