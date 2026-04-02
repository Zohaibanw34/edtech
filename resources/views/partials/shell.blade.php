@php
    $active = $active ?? null;
    $page = $page ?? null;
@endphp

<header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/80 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-violet-500 text-white font-semibold">E</span>
                <div class="leading-tight">
                    <div class="text-sm font-semibold">{{ config('app.name', 'Edtech') }}</div>
                    <div class="text-xs text-slate-500">Learn better, faster</div>
                </div>
            </a>
        </div>

        <div class="flex flex-1 items-center justify-end gap-2">
            <div class="hidden w-full max-w-md sm:block">
                <label class="relative block">
                    <span class="sr-only">Search courses</span>
                    <input
                        id="course-search"
                        type="search"
                        placeholder="Search courses…"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none ring-0 placeholder:text-slate-400 focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                        data-search-input
                    />
                    <input type="hidden" data-page value="{{ $page }}" />
                </label>
            </div>

            <a
                href="{{ url('/login') }}"
                class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50"
                data-auth-only="guest"
            >
                Log in
            </a>
            <button
                type="button"
                class="hidden items-center rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50"
                data-auth-only="authed"
                data-logout
            >
                Logout
            </button>
        </div>
    </div>
</header>

