<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    {{-- Tailwind CDN (ใช้ก่อน ถ้ายังไม่ vite) --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>



    <style>
        body { font-family: 'Manrope', sans-serif; }
    </style>

    @stack('styles')

    <script>
document.addEventListener("DOMContentLoaded", function () {

    function updateClock() {
        const now = new Date();

        const datetime = now.toLocaleString('th-TH', {
            dateStyle: 'full',
            timeStyle: 'medium'
        });

        document.getElementById('clock').textContent = datetime;
    }

    updateClock();
    setInterval(updateClock, 1000);

});
</script>
</head>


<body class="bg-background-light text-slate-900">



<div class="flex h-screen overflow-hidden">

    {{-- ================= SIDEBAR ================= --}}
    <aside class="w-64 bg-white border-r border-slate-200  flex flex-col shrink-0">
    @php
    function active($route) {
        return request()->routeIs($route)
            ? 'bg-blue-300/40 font-semibold text-blue-600'
            : 'hover:bg-slate-100';
    }
    @endphp

        <div class="p-6 flex items-center gap-3">

            <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">

            </div>
            <h1 class=" font-extrabold text-xl">
                <span class="text-primary">Stock<span class="text-blue-600">gay</span></span>
            </h1>
        </div>

        {{-- Menu --}}
        <nav class="flex-1 px-4 py-4 space-y-1">

            <a href="{{ route('dash') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl {{ active('dash') }} ">
                <span class="material-icons">dashboard</span>
                Dashboard
            </a>

            <a href="{{ route('inventory') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ active('inventory') }}">
                <span class="material-icons">inventory_2</span>
                Inventory
            </a>

            <a href="{{ route('sales') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ active('sales') }}">
                <span class="material-icons">point_of_sale</span>
                Sales
            </a>

            <a href="{{ route('customers') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ active('customers') }}">
                <span class="material-icons">group</span>
                Customers
            </a>

            <a href="{{ route('history') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ active('history') }}">
                <span class="material-icons">history</span>
                History
            </a>

            <a href="{{ route('suppliers') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ active('suppliers') }}">
                <span class="material-icons">supervisor_account</span>
                Stock in
            </a>
            

            <a href="{{ route('user_acc') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ active('user_acc') }}">
                <span class="material-icons">supervisor_account</span>
            User
            </a>

        </nav>

        {{-- Support --}}
        <div class="p-4 mt-auto ">
            <div class="bg-slate-50 rounded-xl p-4 text-center">
                <form method="POST" action="{{ route('logout') }}">
                @csrf
                {{--
                <x-responsive-nav-link href="{{ route('logout') }}"
                                   @click.prevent="$root.submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                --}}
                <button type="submit" class="button-logout ">Logout</button>

            </form>
            </div>
        </div>

    </aside>


    {{-- ================= MAIN ================= --}}
    <main class="flex-1 overflow-y-auto">

        {{-- HEADER --}}
        <header class="sticky top-0 z-10 bg-white backdrop-blur border-b border-slate-200 px-8 py-4 flex justify-between">

            {{-- Search
            <input type="text"
                   placeholder="Search..."
                   class="bg-slate-100 dark:bg-slate-800 rounded-full px-4 py-2 text-sm w-80">
            --}}
            <div class="flex items-center gap-3">
                <h4 class="text-2xl font-bold">@yield('title')</h4>
            </div>

            {{-- Profile --}}

{{--
            <div class="flex items-center gap-3">
                <span class="material-icons">notifications</span>

--}}
                <div>
                    <span id="clock" class="" ></span>
                </div>

                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-400">{{ Auth::user()->role }}</p>
                </div>


        </header>


        {{-- ================= PAGE CONTENT ================= --}}
        <div class="p-8">
            @yield('content')
        </div>

    </main>

</div>

@stack('scripts')

</body>
</html>
