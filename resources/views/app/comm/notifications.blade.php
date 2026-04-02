@php
    $title = 'Notifications';
@endphp

<x-app-layout :title="$title" page="notifications" active="account">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Notifications</h1>
            <p class="mt-1 text-sm text-slate-600">From <span class="font-mono">GET /api/notifications</span>.</p>
        </div>
        <div class="text-sm font-semibold text-slate-700">
            Unread: <span class="font-mono" data-unread-count>0</span>
        </div>
    </div>

    <div class="mt-6 grid gap-3" data-notification-list>
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">Loading…</div>
    </div>
</x-app-layout>

