@props(['name', 'class' => 'h-5 w-5'])
@php
    $icons = [
        'academic-cap' => 'academic-cap', 'arrow-right' => 'arrow-right', 'bell' => 'bell',
        'bolt' => 'bolt', 'briefcase' => 'briefcase', 'chart' => 'chart-bar', 'check' => 'check',
        'document' => 'document-text', 'handshake' => 'hand-raised', 'heart' => 'heart',
        'inbox' => 'inbox', 'light-bulb' => 'light-bulb', 'lock' => 'lock-closed',
        'mail' => 'envelope', 'rocket' => 'rocket-launch', 'sparkles' => 'sparkles',
        'target' => 'cursor-arrow-rays', 'users' => 'users',
    ];
    $iconName = $icons[$name] ?? 'question-mark-circle';
@endphp
{{ svg('heroicon-o-'.$iconName, $class, ['aria-hidden' => 'true']) }}
