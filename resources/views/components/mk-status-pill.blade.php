@props(['status', 'rechazadaEnNivel' => null])

@php
$map = [
    'borrador'                 => ['dot' => '#94A3B8', 'text' => '#64748B', 'bg' => 'rgba(148,163,184,.12)', 'label' => 'Borrador'],
    'pendiente_jefe'           => ['dot' => '#D97706', 'text' => '#92400E', 'bg' => 'rgba(245,158,11,.12)',  'label' => 'Jefe'],
    'pendiente_administracion' => ['dot' => '#EA580C', 'text' => '#C2410C', 'bg' => 'rgba(234,88,12,.12)',   'label' => 'Recursos Materiales'],
    'pendiente_jefa_adm'       => ['dot' => '#2563EB', 'text' => '#1E40AF', 'bg' => 'rgba(37,99,235,.12)',   'label' => 'Administración'],
    'pendiente_direccion'      => ['dot' => '#7C3AED', 'text' => '#5B21B6', 'bg' => 'rgba(124,58,237,.12)', 'label' => 'Dirección'],
    'aprobada'                 => ['dot' => '#16A34A', 'text' => '#15803D', 'bg' => 'rgba(22,163,74,.12)',   'label' => 'Aprobada'],
    'rechazada'                => ['dot' => '#DC2626', 'text' => '#B91C1C', 'bg' => 'rgba(239,68,68,.12)',   'label' => 'Rechazada'],
];

$nivelesRechazo = [
    'jefe'                => 'Jefe',
    'recursos_materiales' => 'RM',
    'administracion'      => 'Administración',
    'direccion'           => 'Dirección',
];

$s = $map[$status] ?? ['dot' => '#94A3B8', 'text' => '#64748B', 'bg' => 'rgba(148,163,184,.12)', 'label' => $status];

// Append rejection level to label
if ($status === 'rechazada' && $rechazadaEnNivel && isset($nivelesRechazo[$rechazadaEnNivel])) {
    $s['label'] = 'Rechazada en ' . $nivelesRechazo[$rechazadaEnNivel];
}
@endphp

<span style="
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    background: {{ $s['bg'] }};
    color: {{ $s['text'] }};
">
    <span style="
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: {{ $s['dot'] }};
        flex-shrink: 0;
    "></span>
    {{ $s['label'] }}
</span>
