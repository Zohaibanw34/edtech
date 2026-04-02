@php
    $title = 'Course';
@endphp

<x-app-layout :title="$title" page="course-detail" active="courses">
    <div class="grid gap-6 lg:grid-cols-12" data-course-detail data-course-id="{{ $courseId }}">
        <section class="lg:col-span-7">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight" data-course-title>Loading…</h1>
                        <p class="mt-2 text-sm text-slate-600" data-course-description></p>
                        <div class="mt-3 flex flex-wrap gap-2 text-xs text-slate-600">
                            <span class="rounded-full bg-slate-100 px-3 py-1" data-course-category></span>
                            <span class="rounded-full bg-slate-100 px-3 py-1" data-course-duration></span>
                            <span class="rounded-full bg-slate-100 px-3 py-1" data-course-lessons></span>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
                        data-favorite-toggle
                    >
                        Favorite
                    </button>
                </div>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold text-slate-600">Preview / Player</div>
                    <div class="mt-2 text-sm text-slate-700" data-player-status>Pick a lesson to start.</div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700" type="button" data-buy-course>
                            Buy now
                        </button>
                        <button class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50" type="button" data-mark-watched>
                            Mark +60s watched
                        </button>
                        <button class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50" type="button" data-mark-complete>
                            Mark completed
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <aside class="lg:col-span-5">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="text-sm font-semibold">Lessons</div>
                    <div class="text-xs text-slate-500" data-course-price></div>
                </div>

                <div class="mt-4 grid gap-2" data-lesson-list>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">Loading…</div>
                </div>
            </div>
        </aside>
    </div>
</x-app-layout>

