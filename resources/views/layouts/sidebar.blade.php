@php
  $user = Auth::user();
  $role = $user->personal?->rol_clave ?? $user->role ?? 'guest';
  $homeRoute = $user?->homeRoute() ?? 'dashboard';
  $sidebarSections = config('roles.sidebar_sections');
  $sidebarMenu = config('roles.sidebar_menu');
  $currentRoute = request()->route()?->getName() ?? '';
@endphp

<aside class="sidebar" id="mainSidebar">
  {{-- ── Logo Marakame ─────────────────────────────── --}}
  <div class="sidebar-logo-wrapper">
    <div class="sidebar-logo-circle">
      <img src="{{ asset('images/sidebar/log.png') }}" alt="Instituto Marakame"
        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
      <span class="sidebar-logo-fallback" style="display:none;">
        <span style="font-size:20px;font-weight:800;color:var(--mk-primary);">MK</span>
      </span>
    </div>
  </div>

  {{-- ── Navegación ────────────────────────────────── --}}
  <nav class="sidebar-nav">
    @foreach($sidebarMenu as $group)
      @if(in_array($role, $sidebarSections[$group['key']] ?? []))
        @foreach($group['items'] as $item)
          @if(in_array($role, $item['exclude_roles'] ?? []))
            @continue
          @endif
          @php
            $targetRoute = $item['route'] === 'dashboard' ? $homeRoute : $item['route'];
            $isActive = $item['route'] === 'dashboard'
              ? in_array($currentRoute, ['dashboard', $homeRoute], true)
              : str_starts_with($currentRoute, $item['prefix']);
          @endphp
          @php $badge = $sidebarBadges[$item['route']] ?? null; @endphp
          <a href="{{ route($targetRoute) }}" class="sidebar-item {{ $isActive ? 'active' : '' }}"
            title="{{ $item['label'] }}@if($badge) — {{ $badge }} pendiente(s)@endif">
            <span class="sidebar-item-icon" style="position:relative">
              <img src="{{ asset('images/sidebar/' . $item['icon']) }}" alt="{{ $item['label'] }}"
                onerror="this.style.display='none';">
              @if($badge)
                <span class="sidebar-badge">{{ $badge > 99 ? '99+' : $badge }}</span>
              @endif
            </span>
            <span class="sidebar-item-label">
              {{ $item['label'] }}
              @if($badge)
                <span class="sidebar-badge-inline">{{ $badge > 99 ? '99+' : $badge }}</span>
              @endif
            </span>
          </a>
        @endforeach
      @endif
    @endforeach
  </nav>

  {{-- ── Footer: Logo Nayarit ──────────────────────── --}}
  <div class="sidebar-footer-logo">
    <div class="sidebar-nayarit-badge">
      <img src="{{ asset('images/logos/escudo_nay.png') }}" alt="Gobierno de Nayarit"
        onerror="this.style.display='none';this.nextElementSibling.style.display='block';">
      <span class="sidebar-nayarit-fallback"
        style="display:none;font-size:11px;color:var(--mk-accent);text-align:center;">
        Nayarit
      </span>
    </div>
  </div>
</aside>