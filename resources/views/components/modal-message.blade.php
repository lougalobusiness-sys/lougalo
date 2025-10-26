@props(['type' => 'success'])

@php
$icons = [
    'success' => 'fa-circle-check',
    'error' => 'fa-circle-xmark',
    'info' => 'fa-circle-info',
    'warning' => 'fa-triangle-exclamation'
];

$colors = [
    'success' => ['bg' => '#10b981', 'light' => '#d1fae5', 'text' => '#065f46'],
    'error' => ['bg' => '#ef4444', 'light' => '#fee2e2', 'text' => '#991b1b'],
    'info' => ['bg' => '#3b82f6', 'light' => '#dbeafe', 'text' => '#1e40af'],
    'warning' => ['bg' => '#f59e0b', 'light' => '#fef3c7', 'text' => '#92400e']
];

$icon = $icons[$type] ?? $icons['success'];
$color = $colors[$type] ?? $colors['success'];
@endphp

<div 
    x-data="{ show: true }" 
    x-show="show" 
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 scale-90"
    x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-90"
    @keydown.escape.window="show = false"
    style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 9999; padding: 20px;"
    @click.self="show = false"
>
    <div 
        style="background: white; border-radius: 12px; max-width: 450px; width: 100%; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); overflow: hidden;"
        @click.stop
    >
        <!-- Header -->
        <div style="background: {{ $color['light'] }}; padding: 24px; text-align: center;">
            <div style="width: 64px; height: 64px; background: {{ $color['bg'] }}; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                <i class="fa-solid {{ $icon }}" style="font-size: 32px; color: white;"></i>
            </div>
            <h3 style="font-size: 20px; font-weight: 700; color: {{ $color['text'] }}; margin: 0;">
                {{ $slot }}
            </h3>
        </div>

        <!-- Body -->
        @if(isset($message))
        <div style="padding: 20px 24px; color: #475569; font-size: 15px; line-height: 1.6; text-align: center;">
            {{ $message }}
        </div>
        @endif

        <!-- Footer -->
        <div style="padding: 16px 24px; background: #f8fafc; text-align: center;">
            <button 
                @click="show = false" 
                style="background: {{ $color['bg'] }}; color: white; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.2s; font-family: 'Inter', sans-serif;"
                onmouseover="this.style.opacity='0.9'; this.style.transform='translateY(-1px)';"
                onmouseout="this.style.opacity='1'; this.style.transform='translateY(0)';"
            >
                OK, J'ai compris
            </button>
        </div>
    </div>
</div>
