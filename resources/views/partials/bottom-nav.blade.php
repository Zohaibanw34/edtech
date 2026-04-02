@php
    $active = $active ?? null;
@endphp

<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white">
    <div class="mx-auto grid max-w-6xl grid-cols-5 gap-1 px-2 py-2 sm:px-6 lg:px-8">
        @php
            $items = [
                ['key' => 'home', 'label' => 'Home', 'href' => url('/app/dashboard')],
                ['key' => 'courses', 'label' => 'Courses', 'href' => url('/app/courses')],
                ['key' => 'my', 'label' => 'My', 'href' => url('/app/me/courses')],
                ['key' => 'messages', 'label' => 'Messages', 'href' => url('/app/messages')],
                ['key' => 'account', 'label' => 'Account', 'href' => url('/app/account')],
            ];
        @endphp

        @foreach ($items as $item)
            <a
                href="{{ $item['href'] }}"
                class="{{ $active === $item['key'] ? 'text-blue-600' : 'text-slate-600' }} flex flex-col items-center justify-center rounded-xl px-2 py-2 text-xs font-medium hover:bg-slate-50"
                data-nav="{{ $item['key'] }}"
            >
                <span class="{{ $active === $item['key'] ? 'bg-blue-100' : 'bg-slate-100' }} mb-1 inline-flex h-8 w-10 items-center justify-center rounded-xl">
                    <span class="h-2.5 w-2.5 rounded-full {{ $active === $item['key'] ? 'bg-blue-600' : 'bg-slate-500' }}"></span>
                </span>
                {{ $item['label'] }}
            </a>
        @endforeach
    </div>
</nav>

