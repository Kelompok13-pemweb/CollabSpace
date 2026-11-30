@props(['name', 'class' => 'h-5 w-5'])
@php
    $icons = [
        'academic-cap' => 'academic-cap', 'arrow-right' => 'arrow-right', 'arrow-up-right' => 'arrow-up-right', 'bell' => 'bell',
        'bolt' => 'bolt', 'briefcase' => 'briefcase', 'chart' => 'chart-bar', 'check' => 'check',
        'document' => 'document-text', 'handshake' => 'hand-raised', 'heart' => 'heart',
        'inbox' => 'inbox', 'light-bulb' => 'light-bulb', 'lock' => 'lock-closed',
        'mail' => 'envelope', 'rocket' => 'rocket-launch', 'sparkles' => 'sparkles',
        'target' => 'cursor-arrow-rays', 'users' => 'users', 'manage' => 'adjustments-horizontal',
        'preview' => 'eye', 'edit' => 'pencil-square', 'submit' => 'paper-airplane',
        'trash' => 'trash', 'publish' => 'globe-alt', 'archive' => 'archive-box', 'campaign-review' => 'megaphone',
        'download' => 'arrow-down-tray', 'upload' => 'arrow-up-tray', 'close' => 'x-mark',
        'revision' => 'arrow-path', 'detail' => 'information-circle',
    ];
    $iconName = $icons[$name] ?? 'question-mark-circle';
@endphp
{{ svg('heroicon-o-'.$iconName, $class, ['aria-hidden' => 'true']) }}
