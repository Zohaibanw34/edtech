@php
    $title = 'Checkout';
@endphp

<x-app-layout :title="$title" page="checkout" active="courses">
    <div class="mx-auto max-w-3xl" data-checkout data-course-id="{{ $courseId }}">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight">Checkout</h1>
                    <p class="mt-1 text-sm text-slate-600">Mock payment flow backed by your API.</p>
                </div>
                <a class="text-sm font-semibold text-blue-700 hover:underline" href="{{ url('/app/courses/'.$courseId) }}">Back to course</a>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold text-slate-600">Course</div>
                    <div class="mt-2 text-sm font-semibold text-slate-900" data-course-title>Loading…</div>
                    <div class="mt-1 text-xs text-slate-600" data-course-price></div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold text-slate-600">Payment status</div>
                    <div class="mt-2 text-sm text-slate-900" data-payment-status>Not started</div>
                    <div class="mt-1 text-xs text-slate-600">Endpoint: <span class="font-mono">/api/payments/*</span></div>
                </div>
            </div>

            <div class="mt-6 grid gap-4">
                <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700" type="button" data-start-checkout>
                    Start checkout
                </button>

                <form class="hidden grid gap-3 rounded-2xl border border-slate-200 bg-white p-4" data-confirm-form>
                    <div class="text-sm font-semibold">Confirm payment</div>
                    <div class="text-xs text-slate-600">If your account has a transaction PIN, enter it here.</div>
                    <input name="transaction_pin" inputmode="numeric" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm" placeholder="PIN (optional)" />
                    <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800" type="submit">
                        Confirm
                    </button>
                    <div class="hidden rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" data-error></div>
                </form>

                <div class="hidden rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" data-success></div>
            </div>
        </div>
    </div>
</x-app-layout>

