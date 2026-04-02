@php
    $title = 'Sign up';
@endphp

<x-app-layout :title="$title" page="signup" active="home">
    <div class="mx-auto grid max-w-4xl gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h1 class="text-2xl font-semibold tracking-tight">Create your account</h1>
                <p class="mt-2 text-sm text-slate-600">Sign up with email, or use OAuth.</p>

                <div class="mt-6 grid gap-2">
                    <a
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm hover:bg-slate-50"
                        href="{{ url('/social/google') }}"
                    >
                        Sign up with Google
                    </a>
                    <a
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm hover:bg-slate-50"
                        href="{{ url('/social/facebook') }}"
                    >
                        Sign up with Facebook
                    </a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <form class="grid gap-4" data-signup-form>
                    <div>
                        <label class="text-sm font-semibold text-slate-700">Name</label>
                        <input
                            name="name"
                            type="text"
                            autocomplete="name"
                            placeholder="Your name"
                            class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                        />
                    </div>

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

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-sm font-semibold text-slate-700">Password</label>
                            <input
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                required
                            />
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-slate-700">Confirm</label>
                            <input
                                name="password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                                required
                            />
                        </div>
                    </div>

                    <label class="flex items-start gap-2 text-sm text-slate-700">
                        <input name="terms_accepted" type="checkbox" class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-600" required />
                        <span>I agree to the terms.</span>
                    </label>

                    <button
                        class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700"
                        type="submit"
                    >
                        Create account
                    </button>

                    <div class="text-sm">
                        Already have an account?
                        <a class="font-semibold text-blue-700 hover:underline" href="{{ url('/login') }}">Log in</a>
                    </div>

                    <div class="hidden rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" data-error></div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

