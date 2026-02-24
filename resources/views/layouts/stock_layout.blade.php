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
</head>

<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100">

<div class="flex h-screen overflow-hidden">

    {{-- ================= SIDEBAR ================= --}}
    <aside class="w-64 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 flex flex-col shrink-0">

        {{-- Logo --}}
        <div class="p-6 flex items-center gap-3">
            <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                <span class="material-icons text-white">local_bar</span>
            </div>
            <h1 class="font-extrabold text-xl">
                Wholesale<span class="text-primary">Bev</span>
            </h1>
        </div>

        {{-- Menu --}}
        <nav class="flex-1 px-4 py-4 space-y-1">

            <a href="{{ route('dash') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800">
                <span class="material-icons">dashboard</span>
                Dashboard
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800">
                <span class="material-icons">inventory_2</span>
                Inventory
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800">
                <span class="material-icons">point_of_sale</span>
                Sales
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800">
                <span class="material-icons">group</span>
                Customers
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800">
                <span class="material-icons">History</span>
                History
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800">
                <span class="material-icons">supervisor_account</span>
                Suppliers
            </a>

        </nav>

        {{-- Support --}}
        <div class="p-4 mt-auto">
            <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-4">
                <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="button-logout">Logout</button>
            </form>
            </div>
        </div>

    </aside>


    {{-- ================= MAIN ================= --}}
    <main class="flex-1 overflow-y-auto">

        {{-- HEADER --}}
        <header class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur border-b border-slate-200 dark:border-slate-800 px-8 py-4 flex justify-between">

            {{-- Search --}}
            <input type="text"
                   placeholder="Search..."
                   class="bg-slate-100 dark:bg-slate-800 rounded-full px-4 py-2 text-sm w-80">

            {{-- Profile --}}
            <div class="flex items-center gap-3">
                <span class="material-icons">notifications</span>

                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold">Admin</p>
                    <p class="text-xs text-slate-400">Administrator</p>
                </div>

                <img src="https://i.pravatar.cc/40"
                     class="w-10 h-10 rounded-full">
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
