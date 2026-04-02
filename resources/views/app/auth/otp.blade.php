@php
    $title = 'Continue with phone';
@endphp

<x-app-layout :title="$title" page="otp" active="home">
    <div class="mx-auto grid max-w-4xl gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h1 class="text-2xl font-semibold tracking-tight">Verify your phone</h1>
                <p class="mt-2 text-sm text-slate-600">OTP codes are logged in <span class="font-mono">storage/logs</span> in local dev.</p>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
                    <div class="font-semibold">Flow</div>
                    <ol class="mt-2 list-decimal pl-5 text-xs text-slate-600">
                        <li>Enter your phone and send code</li>
                        <li>Enter the 4-digit OTP</li>
                        <li>You’ll be signed in and redirected</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <form class="grid gap-4" data-otp-send-form>
                    <div>
                        <label class="text-sm font-semibold text-slate-700">Phone</label>
                        <input
                            name="phone"
                            type="tel"
                            placeholder="+1 555 0100"
                            class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            required
                        />
                    </div>

                    <button class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700" type="submit">
                        Send code
                    </button>

                    <div class="hidden rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" data-success></div>
                    <div class="hidden rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" data-error></div>
                </form>

                <div class="my-6 border-t border-slate-200"></div>

                <form class="grid gap-4" data-otp-verify-form>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-sm font-semibold text-slate-700">Phone</label>
                            <input
                                name="phone"
                                type="tel"
                                placeholder="+1 555 0100"
                                class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                required
                            />
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-slate-700">Code</label>
                            <input
                                name="code"
                                inputmode="numeric"
                                pattern="[0-9]{4}"
                                placeholder="1234"
                                class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                required
                            />
                        </div>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-700">Name (optional)</label>
                        <input
                            name="name"
                            type="text"
                            placeholder="Learner"
                            class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                        />
                    </div>

                    <button class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800" type="submit">
                        Verify & sign in
                    </button>

                    <div class="hidden rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" data-error></div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

