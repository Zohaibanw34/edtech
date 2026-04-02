@php
    $title = 'Dashboard';
@endphp

<x-app-layout :title="$title" page="dashboard" active="home">
    <div class="grid gap-6 lg:grid-cols-12">
        <section class="lg:col-span-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-xs font-semibold text-slate-500">Greeting</div>
                <div class="mt-2 text-2xl font-semibold tracking-tight" data-dashboard-greeting>Hi</div>
                <div class="mt-1 text-sm text-slate-600" data-dashboard-tagline>Loading…</div>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold text-slate-500">Learned today</div>
                        <div class="mt-2 text-xl font-semibold"><span data-today-minutes>0</span><span class="text-sm text-slate-500"> min</span></div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold text-slate-500">Streak</div>
                        <div class="mt-2 text-xl font-semibold">—</div>
                        <div class="text-xs text-slate-500">client-side later</div>
                    </div>
                </div>

                <div class="mt-6">
                    <button
                        class="inline-flex w-full items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700"
                        data-clock-in
                        type="button"
                    >
                        Clock in +10 min
                    </button>
                </div>
            </div>
        </section>

        <section class="lg:col-span-8">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-semibold">Featured courses</div>
                        <div class="text-xs text-slate-600">Loaded from <span class="font-mono">GET /api/home/dashboard</span></div>
                    </div>
                    <a class="text-sm font-semibold text-blue-700 hover:underline" href="{{ url('/app/courses') }}">Browse all</a>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2" data-featured-courses>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">Loading…</div>
                </div>
            </div>

            <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-sm font-semibold">Learning plan</div>
                <div class="mt-1 text-xs text-slate-600">Your enrolled courses (top 5)</div>

                <div class="mt-4 grid gap-3" data-learning-plan>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">No items yet</div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>

