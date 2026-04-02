@php
    $title = 'Signing in';
@endphp

<x-app-layout :title="$title" page="social-callback" active="home">
    <div class="mx-auto max-w-xl" data-social-callback data-provider="{{ $provider }}">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-semibold tracking-tight">Signing you in…</h1>
            <p class="mt-2 text-sm text-slate-600">Completing {{ $provider }} OAuth and storing your API token in local storage.</p>

            <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700" data-status>
                Working…
            </div>
        </div>
    </div>
</x-app-layout>

