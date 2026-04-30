@php
  $user = Auth::user();
  $homeRoute = $user?->homeRoute() ?? 'dashboard';
  $sidebarMenu = config('roles.sidebar_menu');
  $currentRoute = request()->route()?->getName() ?? '';

  // Usa rol_clave (nuevo RBAC) con fallback al rol legacy derivado de puesto
  $rolClave        = $user?->personal?->rol_clave ?? $user?->role ?? 'guest';
  $allowedSections = \App\Helpers\PermissionHelper::sidebarSections($rolClave);
@endphp

<aside class="sidebar" id="mainSidebar">
  {{-- ── Logo Marakame ─────────────────────────────── --}}
  <div class="sidebar-logo-wrapper">
    <div class="sidebar-logo-circle">
      <img src="{{ asset('images/sidebar/log.png') }}"
           alt="Instituto Marakame"
           onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
      <span class="sidebar-logo-fallback" style="display:none;">
        <span style="font-size:20px;font-weight:800;color:var(--mk-primary);">MK</span>
      </span>
    </div>
  </div>

  {{-- ── Navegación ────────────────────────────────── --}}
  <nav class="sidebar-nav">
    @foreach($sidebarMenu as $group)
      @if($group['key'] === 'principal' || in_array($group['key'], $allowedSections))
        @foreach($group['items'] as $item)
          @if(!isset($item['exclude_roles']) || !in_array($rolClave, $item['exclude_roles']))
          @php
            $targetRoute = $item['route'] === 'dashboard' ? $homeRoute : $item['route'];
            $isActive = $item['route'] === 'dashboard'
              ? in_array($currentRoute, ['dashboard', $homeRoute], true)
              : str_starts_with($currentRoute, $item['prefix']);
          @endphp
          <a href="{{ route($targetRoute) }}"
             class="sidebar-item {{ $isActive ? 'active' : '' }}"
             title="{{ $item['label'] }}">
            <span class="sidebar-item-icon">
              <img src="{{ asset('images/sidebar/' . $item['icon']) }}"
                   alt="{{ $item['label'] }}"
                   onerror="this.style.display='none';">
            </span>
            <span class="sidebar-item-label">{{ $item['label'] }}</span>
          </a>
          @endif
        @endforeach
      @endif
    @endforeach
  </nav>

  {{-- ── Footer: Logo Nayarit ──────────────────────── --}}
  <div class="sidebar-footer-logo">
    <div class="sidebar-nayarit-badge">
      <img src="{{ asset('images/logos/escudo_nay.png') }}"
           alt="Gobierno de Nayarit"
           onerror="this.style.display='none';this.nextElementSibling.style.display='block';">
      <span class="sidebar-nayarit-fallback" style="display:none;font-size:20px;color:var(--mk-accent);text-align:center;">
        Nayarit
      </span>
    </div>
  </div>
</aside>
