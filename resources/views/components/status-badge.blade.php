@props(['status'])

@php
    $styles = match($status) {
        'pending' => 'bg-yellow-100 text-yellow-700',
        'approved' => 'bg-green-100 text-green-700',
        'return_pending' => 'bg-orange-100 text-orange-700',
        'returned' => 'bg-blue-100 text-blue-700',
        'rejected' => 'bg-red-100 text-red-700',
        default => 'bg-gray-100 text-gray-700',
    };

    $label = match($status) {
        'pending' => 'Pending',
        'approved' => 'Approved',
        'return_pending' => 'Return Pending',
        'returned' => 'Returned',
        'rejected' => 'Rejected',
        default => ucfirst($status),
    };
@endphp

<span class="{{ $styles }} px-3 py-1 rounded-full text-sm font-medium">
    {{ $label }}
</span>
