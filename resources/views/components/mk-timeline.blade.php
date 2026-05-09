@props(['steps'])
{{--
  steps: array of:
    label   (string)
    meta    (string)
    estado  ('ok' | 'wait' | 'err' | 'no')
    icon    (FontAwesome class, e.g. 'fa-paper-plane')
--}}

@php
$circleMap = [
    'ok'   => ['bg' => 'rgba(22,163,74,.12)',   'color' => '#16A34A', 'icon' => 'fa-check'],
    'wait' => ['bg' => 'rgba(245,158,11,.12)',  'color' => '#D97706', 'icon' => 'fa-hourglass-half'],
    'err'  => ['bg' => 'rgba(239,68,68,.12)',   'color' => '#DC2626', 'icon' => 'fa-times'],
    'no'   => ['bg' => '#F1F5F9',               'color' => '#CBD5E1', 'icon' => null],
];
@endphp

<div>
@foreach($steps as $step)
@php
    $c = $circleMap[$step['estado']] ?? $circleMap['no'];
    $ico = $c['icon'] ?? $step['icon'];
@endphp
<div style="display:flex;align-items:flex-start;gap:14px;padding:14px 0;{{ ! $loop->last ? 'border-bottom:1px solid #F1F5F9;' : '' }}">
    <div style="
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: {{ $c['bg'] }};
        color: {{ $c['color'] }};
        font-size: 13px;
    ">
        <i class="fas {{ $ico }}"></i>
    </div>
    <div>
        <div style="font-size:13px;font-weight:600;color:var(--mk-text);">{{ $step['label'] }}</div>
        <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:2px;line-height:1.5;">{{ $step['meta'] }}</div>
    </div>
</div>
@endforeach
</div>
