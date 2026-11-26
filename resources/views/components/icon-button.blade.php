@props([
    'variant' => 'edit', // edit, view, delete, custom
    'icon' => null,
    'href' => null,
    'type' => 'button',
    'tooltip' => '',
    'ariaLabel' => '',
    'modalTarget' => null,
    'customClass' => ''
])

@php
    $defaultIcon = match($variant) {
        'edit' => 'pencil',
        'view' => 'eye',
        'delete' => 'trash-2',
        default => 'circle'
    };
    
    $lucideIcon = $icon ?? $defaultIcon;
    
    $defaultLabel = match($variant) {
        'edit' => 'Edit',
        'view' => 'Lihat detail',
        'delete' => 'Hapus',
        default => 'Aksi'
    };
    
    $label = !empty($ariaLabel) ? $ariaLabel : (!empty($tooltip) ? $tooltip : $defaultLabel);
    $tip = !empty($tooltip) ? $tooltip : $label;
@endphp

@if($href)
    <a href="{{ $href }}" 
       class="btn-action-ghost action-{{ $variant }} {{ $customClass }}" 
       title="{{ $tip }}" 
       aria-label="{{ $label }}"
       data-bs-toggle="tooltip"
       {{ $attributes }}>
        <i data-lucide="{{ $lucideIcon }}"></i>
    </a>
@else
    <button type="{{ $type }}" 
            class="btn-action-ghost action-{{ $variant }} {{ $customClass }}" 
            title="{{ $tip }}" 
            aria-label="{{ $label }}"
            @if($modalTarget)
                data-bs-toggle="modal" 
                data-bs-target="{{ $modalTarget }}"
            @else
                data-bs-toggle="tooltip"
            @endif
            {{ $attributes }}>
        <i data-lucide="{{ $lucideIcon }}"></i>
    </button>
@endif
