@php
    $title = 'Forgot password';
@endphp

<x-app-layout :title="$title" page="forgot" active="home">
    <div class="mx-auto max-w-xl">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-semibold tracking-tight">Reset your password</h1>
            <p class="mt-2 text-sm text-slate-600">We’ll email you a reset link (local mailer logs to console by default).</p>

            <form class="mt-6 grid gap-4" data-forgot-form>
                <div>
                    <label class="text-sm font-semibold text-slate-700">Email</label>
                    <input
                        name="email"
                        type="email"
                        autocomplete="email"
                        placeholder="you@example.com"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                        required
                    />
                </div>

                <button
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700"
                    type="submit"
                >
                    Send reset link
                </button>

                <div class="text-sm">
                    <a class="font-semibold text-blue-700 hover:underline" href="{{ url('/login') }}">Back to login</a>
                </div>

                <div class="hidden rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" data-success></div>
                <div class="hidden rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" data-error></div>
            </form>
        </div>
    </div>
</x-app-layout>

