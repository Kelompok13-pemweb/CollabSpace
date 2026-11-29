@props(['content' => ''])
<div {{ $attributes->class('rich-text-content') }}>{!! \App\Support\RichText::sanitize($content) !!}</div>
