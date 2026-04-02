@php
    $title = 'Courses';
@endphp

<x-app-layout :title="$title" page="courses" active="courses">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Courses</h1>
            <p class="mt-1 text-sm text-slate-600">Filter and browse courses loaded from the API.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50" data-sort="popular" type="button">Popular</button>
            <button class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50" data-sort="new" type="button">New</button>
            <button class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50" data-sort="all" type="button">All</button>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <aside class="lg:col-span-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-sm font-semibold">Filters</div>
                <div class="mt-4 grid gap-4">
                    <div>
                        <label class="text-xs font-semibold text-slate-600">Category</label>
                        <select class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm" data-category-select>
                            <option value="">All</option>
                        </select>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-slate-600">Min price</label>
                            <input class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm" data-price-min type="number" min="0" placeholder="0" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-600">Max price</label>
                            <input class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm" data-price-max type="number" min="0" placeholder="20000" />
                        </div>
                    </div>

                    <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700" type="button" data-apply-filters>
                        Apply filters
                    </button>
                </div>
            </div>
        </aside>

        <section class="lg:col-span-8">
            <div class="grid gap-4 sm:grid-cols-2" data-course-grid>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">Loading…</div>
            </div>

            <div class="mt-6 flex items-center justify-center">
                <button class="hidden rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50" type="button" data-load-more>
                    Load more
                </button>
            </div>
        </section>
    </div>
</x-app-layout>

