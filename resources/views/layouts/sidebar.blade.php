@php
  $user = Auth::user();
  $role = $user->role ?? 'guest';
  $sidebarSections = config('roles.sidebar_sections');

  $currentRoute = request()->route()?->getName() ?? '';
@endphp

<aside class="sidebar wixarika-border" id="mainSidebar">
  <!-- Brand -->
  <div class="sidebar-brand">
    <div class="brand-icon">MK</div>
    <div class="brand-text">
      <span class="brand-name">Marakame</span>
      <span class="brand-sub">Sistema Clínico</span>
    </div>
  </div>

  <!-- Navigation -->
  <nav class="sidebar-nav">
    {{-- Principal --}}
    @if(in_array($role, $sidebarSections['principal'] ?? []))
    <div class="nav-section">
      <div class="nav-section-header" data-bs-toggle="collapse" data-bs-target="#navPrincipal">
        <i class="section-icon fas fa-th-large"></i>
        <span class="nav-label">Principal</span>
        <i class="section-arrow fas fa-chevron-down"></i>
      </div>
      <div class="collapse show" id="navPrincipal">
        <a href="{{ route('dashboard') }}" class="nav-link-item {{ str_starts_with($currentRoute, 'dashboard') ? 'active' : '' }}">
          <i class="fas fa-chart-pie"></i><span class="nav-text">Dashboard</span>
        </a>
        <a href="{{ route('patients.index') }}" class="nav-link-item {{ str_starts_with($currentRoute, 'patients') ? 'active' : '' }}">
          <i class="fas fa-users"></i><span class="nav-text">Pacientes</span>
        </a>
      </div>
    </div>
    @endif

    {{-- Admisiones --}}
    @if(in_array($role, $sidebarSections['admisiones'] ?? []))
    <div class="nav-section">
      <div class="nav-section-header" data-bs-toggle="collapse" data-bs-target="#navAdmissions">
        <i class="section-icon fas fa-door-open"></i>
        <span class="nav-label">Admisiones</span>
        <i class="section-arrow fas fa-chevron-down"></i>
      </div>
      <div class="collapse show" id="navAdmissions">
        <a href="{{ route('admissions.index') }}" class="nav-link-item {{ str_starts_with($currentRoute, 'admissions') ? 'active' : '' }}">
          <i class="fas fa-clipboard-list"></i><span class="nav-text">Ingresos / Egresos</span>
        </a>
        <a href="{{ route('admissions.create') }}" class="nav-link-item">
          <i class="fas fa-user-plus"></i><span class="nav-text">Nuevo Ingreso</span>
        </a>
      </div>
    </div>
    @endif

    {{-- Clínica --}}
    @if(in_array($role, $sidebarSections['clinica'] ?? []))
    <div class="nav-section">
      <div class="nav-section-header" data-bs-toggle="collapse" data-bs-target="#navClinical">
        <i class="section-icon fas fa-stethoscope"></i>
        <span class="nav-label">Clínica</span>
        <i class="section-arrow fas fa-chevron-down"></i>
      </div>
      <div class="collapse show" id="navClinical">
        <a href="{{ route('sessions.index') }}" class="nav-link-item {{ str_starts_with($currentRoute, 'sessions') ? 'active' : '' }}">
          <i class="fas fa-comments"></i><span class="nav-text">Sesiones Terapia</span>
        </a>
        <a href="{{ route('plans.index') }}" class="nav-link-item {{ str_starts_with($currentRoute, 'plans') ? 'active' : '' }}">
          <i class="fas fa-clipboard-check"></i><span class="nav-text">Planes de Tratamiento</span>
        </a>
        <a href="{{ route('notes.index') }}" class="nav-link-item {{ str_starts_with($currentRoute, 'notes') ? 'active' : '' }}">
          <i class="fas fa-file-medical"></i><span class="nav-text">Notas de Evolución</span>
        </a>
      </div>
    </div>
    @endif

    {{-- Médico --}}
    @if(in_array($role, $sidebarSections['medico'] ?? []))
    <div class="nav-section">
      <div class="nav-section-header" data-bs-toggle="collapse" data-bs-target="#navMedical">
        <i class="section-icon fas fa-heartbeat"></i>
        <span class="nav-label">Médico</span>
        <i class="section-arrow fas fa-chevron-down"></i>
      </div>
      <div class="collapse show" id="navMedical">
        <a href="{{ route('vitals.index') }}" class="nav-link-item {{ str_starts_with($currentRoute, 'vitals') ? 'active' : '' }}">
          <i class="fas fa-heart-pulse"></i><span class="nav-text">Signos Vitales</span>
        </a>
      </div>
    </div>
    @endif

    {{-- Finanzas --}}
    @if(in_array($role, $sidebarSections['finanzas'] ?? []))
    <div class="nav-section">
      <div class="nav-section-header" data-bs-toggle="collapse" data-bs-target="#navFinance">
        <i class="section-icon fas fa-coins"></i>
        <span class="nav-label">Finanzas</span>
        <i class="section-arrow fas fa-chevron-down"></i>
      </div>
      <div class="collapse show" id="navFinance">
        <a href="{{ route('receipts.index') }}" class="nav-link-item {{ str_starts_with($currentRoute, 'receipts') ? 'active' : '' }}">
          <i class="fas fa-file-invoice-dollar"></i><span class="nav-text">Recibos</span>
        </a>
      </div>
    </div>
    @endif

    {{-- Dirección --}}
    @if(in_array($role, $sidebarSections['direccion'] ?? []))
    <div class="nav-section">
      <div class="nav-section-header" data-bs-toggle="collapse" data-bs-target="#navManagement">
        <i class="section-icon fas fa-building"></i>
        <span class="nav-label">Dirección</span>
        <i class="section-arrow fas fa-chevron-down"></i>
      </div>
      <div class="collapse show" id="navManagement">
        <a href="{{ route('users.index') }}" class="nav-link-item {{ str_starts_with($currentRoute, 'users') ? 'active' : '' }}">
          <i class="fas fa-users-cog"></i><span class="nav-text">Gestión de Usuarios</span>
        </a>
      </div>
    </div>
    @endif
  </nav>

  <!-- Footer -->
  <div class="sidebar-footer">
    <div class="d-flex align-items-center gap-10">
      <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
      <div class="sidebar-footer-info" style="margin-left:10px;">
        <div style="font-size:13px;font-weight:600;">{{ $user->name }}</div>
        <div style="font-size:11px;color:var(--mk-text-light);">{{ config('roles.labels.' . $role, $role) }}</div>
      </div>
    </div>
  </div>
</aside>
