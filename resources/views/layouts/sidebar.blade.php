@php
  $user = Auth::user();
  $role = $user->personal?->rol_clave ?? $user->role ?? 'guest';
  $homeRoute = $user?->homeRoute() ?? 'dashboard';
  $sidebarSections = config('roles.sidebar_sections');
  $sidebarMenu = config('roles.sidebar_menu');
  $currentRoute = request()->route()?->getName() ?? '';

  // Mapa de grupos a etiqueta de sección departamental.
  // Grupos consecutivos con la misma etiqueta comparten un solo separador.
  $groupLabels = [
    'admisiones'              => 'Admisiones',
    'estadisticas'            => 'Admisiones',
    'incidencias_ads'         => 'Admisiones',
    'clinica'                 => 'Clínico',
    'agenda_clinica'          => 'Clínico',
    'inventario_pertenencias' => 'Clínico',
    'incidencias_cli'         => 'Clínico',
    'medico'                  => 'Médico',
    'incidencias_med'         => 'Médico',
    'finanzas'                => 'Administración',
    'recursos_materiales'     => 'Administración',
    'almacen'                 => 'Administración',
    'tesoreria'               => 'Administración',
    'rrhh'                    => 'Administración',
    'requisiciones_global'    => 'Administración',
    'juridica'                => 'Jurídico',
    'direccion'               => 'Dirección',
  ];
  $lastLabel = null;

  // Mapa de nombre de archivo de ícono → clase Font Awesome
  $iconMap = [
    'icon-dashboard.png'  => 'fa-gauge-high',
    'icon-admisiones.png' => 'fa-clipboard-user',
    'icon-citas.png'      => 'fa-calendar-check',
    'icon-documentos.png' => 'fa-file-lines',
    'icon-valoracion.png' => 'fa-stethoscope',
    'icon-medico.png'     => 'fa-kit-medical',
    'icon-almacen.png'    => 'fa-boxes-stacked',
    'icon-finanzas.png'   => 'fa-coins',
    'icon-pacientes.png'  => 'fa-users',
    'icon-direccion.png'  => 'fa-building-columns',
  ];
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

  {{-- ── Navegación con scroll indicator ─────────────── --}}
  <div class="sidebar-nav-container"
       x-data="{}"
       x-init="
         const check = () => {
           const nav = $el.querySelector('.sidebar-nav');
           if (!nav) return;
           const hasMore = (nav.scrollHeight - nav.scrollTop - nav.clientHeight) > 10;
           $el.classList.toggle('has-overflow', hasMore && nav.scrollHeight > nav.clientHeight);
         };
         check();
         $el.querySelector('.sidebar-nav')?.addEventListener('scroll', check);
         new ResizeObserver(check).observe($el);
       ">
    <nav class="sidebar-nav">
      @foreach($sidebarMenu as $group)
        @if(!in_array($role, $sidebarSections[$group['key']] ?? [])) @continue @endif
        @php
          // Pre-filtrar items visibles para este rol
          $visibleItems = collect($group['items'])->filter(
            fn($item) => !in_array($role, $item['exclude_roles'] ?? [])
          );
        @endphp
        @if($visibleItems->isEmpty()) @continue @endif

        @php
          $groupLabel    = $groupLabels[$group['key']] ?? null;
          $labelExcluded = in_array($role, $group['label_exclude_roles'] ?? []);
          $showLabel     = $groupLabel && $groupLabel !== $lastLabel && !$labelExcluded;
          if ($showLabel) $lastLabel = $groupLabel;
        @endphp
        @if($showLabel)
          <span class="sidebar-section-label">{{ $groupLabel }}</span>
        @endif

        @foreach($visibleItems as $item)
          @php
            $targetRoute = $item['route'] === 'dashboard' ? $homeRoute : $item['route'];
            $isActive = $item['route'] === 'dashboard'
              ? in_array($currentRoute, ['dashboard', $homeRoute], true)
              : str_starts_with($currentRoute, $item['prefix']);
            $badge = $sidebarBadges[$item['route']] ?? null;
          @endphp
          <a href="{{ route($targetRoute) }}" class="sidebar-item {{ $isActive ? 'active' : '' }}"
            title="{{ $item['label'] }}@if($badge) — {{ $badge }} pendiente(s)@endif">
            <span class="sidebar-item-icon">
              <i class="fas {{ $iconMap[$item['icon']] ?? 'fa-circle-dot' }}"></i>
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
      @endforeach
    </nav>
  </div>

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
