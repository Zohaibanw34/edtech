@props([
    'title' => null,
    'active' => null,
    'page' => null,
])

@php
    $title = $title ?? null;
    $active = $active ?? null;
    $page = $page ?? null;
@endphp

<x-layouts.app :title="$title" :active="$active" :page="$page">
    {{ $slot }}
</x-layouts.app>

