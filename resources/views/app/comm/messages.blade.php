@php
    $title = 'Messages';
@endphp

<x-app-layout :title="$title" page="messages" active="messages">
    <div class="grid gap-6 lg:grid-cols-12">
        <section class="lg:col-span-5">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h1 class="text-lg font-semibold">Conversations</h1>
                    <a class="text-sm font-semibold text-blue-700 hover:underline" href="{{ url('/app/messages/new') }}">New</a>
                </div>

                <div class="mt-4 grid gap-2" data-conversations>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">Loading…</div>
                </div>
            </div>
        </section>

        <section class="lg:col-span-7">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-sm font-semibold" data-thread-title>Select a conversation</div>
                        <div class="text-xs text-slate-600" data-thread-subtitle></div>
                    </div>
                </div>

                <div class="mt-4 h-[420px] overflow-auto rounded-2xl border border-slate-200 bg-slate-50 p-4" data-thread>
                    <div class="text-sm text-slate-600">No thread loaded.</div>
                </div>

                <form class="mt-4 grid gap-3" data-send-message-form>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="sm:col-span-1">
                            <label class="text-xs font-semibold text-slate-600">Recipient ID</label>
                            <input name="recipient_id" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm" placeholder="2" />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-xs font-semibold text-slate-600">Message</label>
                            <input name="body" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm" placeholder="Hi!" />
                        </div>
                    </div>
                    <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700" type="submit">
                        Send
                    </button>
                    <div class="hidden rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" data-error></div>
                </form>
            </div>
        </section>
    </div>
</x-app-layout>

