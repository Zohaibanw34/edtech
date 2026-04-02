@php
    $title = 'My courses';
@endphp

<x-app-layout :title="$title" page="my-courses" active="my">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">My courses</h1>
            <p class="mt-1 text-sm text-slate-600">Your enrollments from <span class="font-mono">GET /api/me/my-courses</span>.</p>
        </div>
        <a class="text-sm font-semibold text-blue-700 hover:underline" href="{{ url('/app/courses') }}">Find new courses</a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2" data-my-courses-grid>
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">Loading…</div>
    </div>
</x-app-layout>

