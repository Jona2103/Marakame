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

  {{-- Toasts Container --}}
  <style>
  /* ── Premium Toast Notification ── */
  .mk-toast-container {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 12px;
    pointer-events: none;
  }
  .mk-toast {
    pointer-events: auto;
    min-width: 320px;
    max-width: 420px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.6);
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    padding: 16px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    transform: translateY(20px);
    opacity: 0;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .mk-toast.show {
    transform: translateY(0);
    opacity: 1;
  }
  .mk-toast-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .mk-toast-success .mk-toast-icon {
    background: rgba(22, 163, 74, 0.1);
    color: #16A34A;
  }
  .mk-toast-error .mk-toast-icon {
    background: rgba(220, 38, 38, 0.1);
    color: #DC2626;
  }
  .mk-toast-info .mk-toast-icon {
    background: rgba(13, 110, 253, 0.1);
    color: #0D6EFD;
  }
  .mk-toast-content {
    flex-grow: 1;
  }
  .mk-toast-title {
    font-size: 13px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 2px;
  }
  .mk-toast-message {
    font-size: 12px;
    color: #4B5563;
    margin: 0;
  }
  .mk-toast-close {
    background: transparent;
    border: none;
    color: #9CA3AF;
    font-size: 14px;
    cursor: pointer;
    padding: 0;
    margin-top: 2px;
    line-height: 1;
    transition: color 0.15s;
  }
  .mk-toast-close:hover {
    color: #4B5563;
  }
  </style>

  {{-- Global Toasts Container --}}
  <div x-data="toastManager" class="mk-toast-container">
    <template x-for="toast in toasts" :key="toast.id">
      <div class="mk-toast" 
           :class="'mk-toast-' + toast.type"
           x-init="$nextTick(() => $el.classList.add('show'))"
           role="alert">
        <div class="mk-toast-icon">
          <i class="fas" :class="toast.type === 'success' ? 'fa-check-circle' : (toast.type === 'error' ? 'fa-times-circle' : 'fa-info-circle')"></i>
        </div>
        <div class="mk-toast-content">
          <div class="mk-toast-title" x-text="toast.title">Notificación</div>
          <div class="mk-toast-message" x-html="toast.message"></div>
        </div>
        <button type="button" class="mk-toast-close" @click="dismiss(toast.id)">
          <i class="fas fa-times"></i>
        </button>
      </div>
    </template>
  </div>

  {{-- Global Double Confirmation Modal --}}
  <div x-data="confirmModal" class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true" x-ref="modal">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 450px;">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,.15);">
        <div class="modal-body p-4 text-center">
          <div class="mb-3 d-flex justify-content-center">
            <div style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;"
                 :style="type === 'danger' ? 'background: rgba(220,38,38,.1); color: #DC2626;' : 'background: rgba(13,110,253,.1); color: #0D6EFD;'">
              <i class="fas" :class="type === 'danger' ? 'fa-exclamation-triangle' : 'fa-question-circle'" style="font-size: 28px;"></i>
            </div>
          </div>
          
          <h5 class="fw-bold text-gray-900 mb-2" x-text="title">Confirmar acción</h5>
          <p class="text-muted small mb-4" x-text="message">¿Está seguro de continuar?</p>
          
          <!-- Double confirmation checkbox -->
          <div class="p-3 bg-light rounded-3 text-start mb-4" style="border: 1px dashed #dee2e6;">
            <div class="form-check d-flex align-items-center gap-2">
              <input class="form-check-input flex-shrink-0" type="checkbox" id="doubleConfirmCheck" x-model="checked" style="cursor: pointer;">
              <label class="form-check-label small text-gray-800 fw-semibold" for="doubleConfirmCheck" x-text="checkboxLabel" style="cursor: pointer;">
                Entiendo las implicaciones y confirmo esta acción.
              </label>
            </div>
          </div>
          
          <div class="d-flex gap-2 justify-content-center">
            <button type="button" class="btn btn-outline-secondary px-4 py-2" data-bs-dismiss="modal" style="border-radius: 10px; font-weight: 600; font-size: 13px;">
              Cancelar
            </button>
            <button type="button" 
                    class="btn px-4 py-2" 
                    :class="type === 'danger' ? 'btn-danger' : 'btn-primary-mk'" 
                    :disabled="!checked"
                    @click="confirm()"
                    style="border-radius: 10px; font-weight: 600; font-size: 13px;">
              Confirmar
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')

  @php
    $flashSuccess = session('success');
    $flashError   = session('error');
    $flashErrors  = $errors->any() ? $errors->all() : [];
  @endphp

  <script>
    // Helper function to register Alpine components regardless of Vite load timing
    function registerAlpine(name, factory) {
      if (window.Alpine) {
        window.Alpine.data(name, factory);
      } else {
        document.addEventListener('alpine:init', () => {
          window.Alpine.data(name, factory);
        });
      }
    }

    registerAlpine('toastManager', () => ({
      toasts: [],
      init() {
        window.showToast = (message, type = 'success', title = null) => {
          const id = Date.now() + Math.random();
          const defaultTitles = {
            success: 'Acción exitosa',
            error: 'Ocurrió un error',
            info: 'Información'
          };
          this.toasts.push({
            id,
            message,
            type,
            title: title || defaultTitles[type] || 'Notificación'
          });
          setTimeout(() => this.dismiss(id), 5000);
        };

        // Trigger standard Laravel session messages
        @if($flashSuccess)
          window.showToast({!! json_encode($flashSuccess) !!}, 'success');
        @endif

        @if($flashError)
          window.showToast({!! json_encode($flashError) !!}, 'error');
        @endif

        @if(count($flashErrors))
          @php
            $errorsHtml = '<ul style="margin: 4px 0 0; padding-left: 16px;">';
            foreach($flashErrors as $err) {
              $errorsHtml .= '<li>' . e($err) . '</li>';
            }
            $errorsHtml .= '</ul>';
          @endphp
          window.showToast({!! json_encode($errorsHtml) !!}, 'error', 'Errores de validación');
        @endif
      },
      dismiss(id) {
        this.toasts = this.toasts.filter(t => t.id !== id);
      }
    }));

    registerAlpine('confirmModal', () => ({
      title: 'Confirmar acción',
      message: '¿Está seguro de continuar?',
      checkboxLabel: 'Entiendo las implicaciones y confirmo esta acción.',
      checked: false,
      type: 'primary',
      callback: null,
      bsModal: null,
      
      init() {
        window.showConfirmModal = (options) => {
          this.title = options.title || 'Confirmar acción';
          this.message = options.message || '¿Está seguro de continuar?';
          this.checkboxLabel = options.checkboxLabel || 'Entiendo las implicaciones y confirmo esta acción.';
          this.type = options.type || 'primary';
          this.callback = options.callback || null;
          this.checked = false;
          
          if (!this.bsModal) {
            this.bsModal = new bootstrap.Modal(this.$refs.modal);
          }
          this.bsModal.show();
        };
        
        window.doubleConfirmForm = (form, message, title = 'Confirmar acción', checkboxLabel = 'Confirmo que deseo realizar esta acción.') => {
          window.showConfirmModal({
            title: title,
            message: message,
            checkboxLabel: checkboxLabel,
            type: 'danger',
            callback: () => {
              form.submit();
            }
          });
        };
      },
      confirm() {
        if (this.checked && this.callback) {
          this.callback();
        }
        if (this.bsModal) {
          this.bsModal.hide();
        }
      }
    }));
  </script>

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
