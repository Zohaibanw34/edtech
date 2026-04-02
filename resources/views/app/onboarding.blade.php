@php
    $title = 'Welcome';
@endphp

<x-app-layout :title="$title" page="onboarding" active="home">
    <div class="grid gap-8 lg:grid-cols-12">
        <section class="lg:col-span-5">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight">Start learning today</h1>
                        <p class="mt-2 text-sm text-slate-600">
                            A simple web frontend (HTML + Tailwind) powered by your Laravel API.
                        </p>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        API: <span class="ml-1 font-mono">/api</span>
                    </span>
                </div>

                <div class="mt-6 flex flex-wrap gap-2">
                    <a href="{{ url('/signup') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                        Sign up
                    </a>
                    <a href="{{ url('/login') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                        Log in
                    </a>
                    <a href="{{ url('/otp') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                        Continue with phone
                    </a>
                </div>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold text-slate-700">Demo credentials</div>
                    <div class="mt-2 grid gap-2 text-sm text-slate-700">
                        <div><span class="font-mono">test@example.com</span> / <span class="font-mono">password</span></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="lg:col-span-7">
            <div class="grid gap-4 sm:grid-cols-3">
                @php
                    $cards = [
                        ['img' => asset('images/onboarding/trials.svg'), 'title' => 'Numerous free trial courses', 'body' => 'Try before you buy and build momentum.'],
                        ['img' => asset('images/onboarding/easy.svg'), 'title' => 'Quick and easy learning', 'body' => 'Short lessons with clear progress.'],
                        ['img' => asset('images/onboarding/plan.svg'), 'title' => 'Create your study plan', 'body' => 'Track minutes, streaks, and goals.'],
                    ];
                @endphp

                @foreach ($cards as $card)
                    <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
                        <img src="{{ $card['img'] }}" alt="" class="h-32 w-full rounded-2xl object-cover" />
                        <div class="mt-3 text-sm font-semibold">{{ $card['title'] }}</div>
                        <div class="mt-1 text-xs text-slate-600">{{ $card['body'] }}</div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-semibold">Already signed in?</div>
                        <div class="text-xs text-slate-600">Open the dashboard to see real API data.</div>
                    </div>
                    <a href="{{ url('/app/dashboard') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                        Go to dashboard
                    </a>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>

