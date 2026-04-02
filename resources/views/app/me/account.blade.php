@php
    $title = 'Account';
@endphp

<x-app-layout :title="$title" page="account" active="account">
    <div class="grid gap-6 lg:grid-cols-12">
        <section class="lg:col-span-5">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 overflow-hidden rounded-2xl bg-slate-100">
                        <img alt="" class="h-12 w-12 object-cover" data-avatar />
                    </div>
                    <div>
                        <div class="text-sm font-semibold" data-user-name>—</div>
                        <div class="text-xs text-slate-600" data-user-email>—</div>
                    </div>
                </div>

                <div class="mt-6 grid gap-2">
                    <a class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50" href="{{ url('/app/notifications') }}">
                        Notifications
                    </a>
                    <a class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50" href="{{ url('/app/favorites') }}">
                        Favorites
                    </a>
                </div>
            </div>
        </section>

        <section class="lg:col-span-7">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Edit profile</h2>
                <form class="mt-4 grid gap-4" data-profile-form>
                    <div>
                        <label class="text-sm font-semibold text-slate-700">Name</label>
                        <input name="name" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100" />
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-700">Avatar URL</label>
                        <input name="avatar_url" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100" placeholder="https://…" />
                    </div>

                    <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700" type="submit">
                        Save
                    </button>

                    <div class="hidden rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" data-success></div>
                    <div class="hidden rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" data-error></div>
                </form>
            </div>

            <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Transaction PIN</h2>
                <p class="mt-1 text-sm text-slate-600">Used for confirming payments in the mock checkout.</p>

                <form class="mt-4 grid gap-4 sm:grid-cols-2" data-pin-form>
                    <div>
                        <label class="text-sm font-semibold text-slate-700">PIN</label>
                        <input name="pin" inputmode="numeric" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100" placeholder="1234" />
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-slate-700">Confirm</label>
                        <input name="pin_confirmation" inputmode="numeric" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100" placeholder="1234" />
                    </div>
                    <div class="sm:col-span-2">
                        <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800" type="submit">
                            Save PIN
                        </button>
                    </div>
                    <div class="hidden rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800 sm:col-span-2" data-success></div>
                    <div class="hidden rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 sm:col-span-2" data-error></div>
                </form>
            </div>
        </section>
    </div>
</x-app-layout>

