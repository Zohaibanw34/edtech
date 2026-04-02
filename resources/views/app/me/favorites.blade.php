@php
    $title = 'Favorites';
@endphp

<x-app-layout :title="$title" page="favorites" active="courses">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Favorites</h1>
            <p class="mt-1 text-sm text-slate-600">Saved courses from <span class="font-mono">GET /api/me/favourites</span>.</p>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2" data-favorites-grid>
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">Loading…</div>
    </div>
</x-app-layout>

