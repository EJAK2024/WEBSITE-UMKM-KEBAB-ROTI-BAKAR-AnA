@php
    $map = [
        'Diproses' => 'bg-primary',
        'Selesai' => 'bg-success',
        'Diantar' => 'bg-info',
        'Dibatalkan' => 'bg-danger',
    ];
    $class = $map[$status] ?? 'bg-secondary';
@endphp
<span class="badge badge-status {{ $class }}">{{ $status }}</span>
