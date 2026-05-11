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
  @vite(['resources/js/app.js'])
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
      @yield('content')
    </div>
  </div>

  {{-- ── Global Flash Modal ── --}}
  @php
    $flashSuccess = session('success');
    $flashError   = session('error');
    $flashErrors  = $errors->any() ? $errors->all() : [];
  @endphp

  @if($flashSuccess || $flashError || count($flashErrors))
  <div class="modal fade" id="flashModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
      <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.18);">
        <div class="modal-body text-center p-5">
          @if($flashSuccess)
            <div style="width:64px;height:64px;border-radius:50%;background:rgba(22,163,74,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
              <i class="fas fa-check-circle" style="font-size:32px;color:#16A34A;"></i>
            </div>
            <h5 style="font-weight:700;color:#111827;margin-bottom:10px;">Acción exitosa</h5>
            <p style="color:#6B7280;font-size:14px;margin-bottom:0;">{{ $flashSuccess }}</p>
          @elseif($flashError)
            <div style="width:64px;height:64px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
              <i class="fas fa-times-circle" style="font-size:32px;color:#DC2626;"></i>
            </div>
            <h5 style="font-weight:700;color:#111827;margin-bottom:10px;">Ocurrió un error</h5>
            <p style="color:#6B7280;font-size:14px;margin-bottom:0;">{{ $flashError }}</p>
          @elseif(count($flashErrors))
            <div style="width:64px;height:64px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
              <i class="fas fa-exclamation-triangle" style="font-size:32px;color:#DC2626;"></i>
            </div>
            <h5 style="font-weight:700;color:#111827;margin-bottom:10px;">Errores de validación</h5>
            <ul style="text-align:left;color:#6B7280;font-size:13px;padding-left:18px;margin-bottom:0;">
              @foreach($flashErrors as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          @endif
          <button type="button" class="btn btn-primary-mk mt-4 px-5" data-bs-dismiss="modal">Aceptar</button>
        </div>
      </div>
    </div>
  </div>
  @endif

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')

  @if($flashSuccess || $flashError || count($flashErrors))
  <script>
    (function () {
      var fm = new bootstrap.Modal(document.getElementById('flashModal'), { backdrop: true });
      fm.show();
    })();
  </script>
  @endif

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
