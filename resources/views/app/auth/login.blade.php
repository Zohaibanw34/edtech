@php
    $title = 'Log in';
@endphp

<x-app-layout :title="$title" page="login" active="home">
    <div class="mx-auto grid max-w-4xl gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h1 class="text-2xl font-semibold tracking-tight">Log in</h1>
                <p class="mt-2 text-sm text-slate-600">Use email/password or continue with Google/Facebook.</p>

                <div class="mt-6 grid gap-2">
                    <a
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm hover:bg-slate-50"
                        href="{{ url('/social/google') }}"
                    >
                        Continue with Google
                    </a>
                    <a
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm hover:bg-slate-50"
                        href="{{ url('/social/facebook') }}"
                    >
                        Continue with Facebook
                    </a>
                </div>

                <div class="mt-6 text-xs text-slate-500">
                    Phone OTP? <a class="font-semibold text-blue-700 hover:underline" href="{{ url('/otp') }}">Continue with phone</a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <form class="grid gap-4" data-login-form>
                    <div>
                        <label class="text-sm font-semibold text-slate-700">Email</label>
                        <input
                            name="email"
                            type="email"
                            autocomplete="email"
                            placeholder="you@example.com"
                            class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            value="test@example.com"
                            required
                        />
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-700">Password</label>
                        <input
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                            value="password"
                            required
                        />
                    </div>

                    <button
                        class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700"
                        type="submit"
                    >
                        Log in
                    </button>

                    <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
                        <a class="font-semibold text-slate-700 hover:underline" href="{{ url('/forgot') }}">Forgot password?</a>
                        <a class="font-semibold text-blue-700 hover:underline" href="{{ url('/signup') }}">Create account</a>
                    </div>

                    <div class="hidden rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" data-error></div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

