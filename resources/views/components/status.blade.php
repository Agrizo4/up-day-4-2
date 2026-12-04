@props(['status'])

@php
    $color = match($status) {
        \App\Models\Booking::NEW => 'secondary',
        \App\Models\Booking::SCHEDULED => 'primary',
        \App\Models\Booking::COMPLETED => 'success',
        default => 'secondary',
    };
@endphp
<span class="badge text-bg-{{ $color }} text-wrap">{{ $status }}</span>
