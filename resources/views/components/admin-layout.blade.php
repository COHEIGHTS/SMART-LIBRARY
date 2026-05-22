<!DOCTYPE html>
<html lang="en"
      x-data="{
            sidebarOpen: true,
            darkMode: localStorage.getItem('adminDarkMode') === 'true',
            adminDropdown: false,

            toggleDarkMode() {
                this.darkMode = !this.darkMode;
                localStorage.setItem('adminDarkMode', this.darkMode);
            }
      }"
      x-init="$watch('darkMode', value => {
            document.documentElement.classList.toggle('dark', value);
            localStorage.setItem('adminDarkMode', value);
      });

      document.documentElement.classList.toggle('dark', darkMode);">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 dark:bg-[#050816] text-gray-900 dark:text-white transition-all duration-500">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside
        :class="sidebarOpen ? 'w-72' : 'w-24'"
        class="flex flex-col transition-all duration-300
               bg-slate-950 text-white border-r border-white/10 shadow-2xl"
    >

        <!-- LOGO -->
        <div class="h-24 px-6 flex items-center justify-between border-b border-white/10">

            <div class="flex items-center gap-3">

                <div class="w-14 h-14 rounded-2xl
                            bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500
                            flex items-center justify-center text-2xl shadow-lg">
                    🛠️
                </div>

                <div x-show="sidebarOpen" x-transition>
                    <h1 class="text-xl font-black text-white">
                        Admin Panel
                    </h1>
                    <p class="text-xs text-gray-400">
                        Smart Library System
                    </p>
                </div>

            </div>

            <button @click="sidebarOpen = !sidebarOpen"
                    class="text-white hover:text-indigo-300 text-xl">
                ☰
            </button>

        </div>

        <!-- NAVIGATION -->
        <nav class="flex-1 p-4 space-y-3 overflow-y-auto">

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all
               {{ request()->routeIs('admin.dashboard')
                    ? 'bg-indigo-600 text-white shadow-lg'
                    : 'hover:bg-white/10 text-white/80' }}">
                📊 <span x-show="sidebarOpen">Dashboard</span>
            </a>

            <a href="{{ route('admin.books') }}"
               class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all
               {{ request()->routeIs('admin.books')
                    ? 'bg-indigo-600 text-white shadow-lg'
                    : 'hover:bg-white/10 text-white/80' }}">
                📚 <span x-show="sidebarOpen">Books</span>
            </a>

            <a href="{{ route('admin.students') }}"
               class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all
               {{ request()->routeIs('admin.students')
                    ? 'bg-indigo-600 text-white shadow-lg'
                    : 'hover:bg-white/10 text-white/80' }}">
                👨‍🎓 <span x-show="sidebarOpen">Students</span>
            </a>

            <a href="{{ route('admin.borrowings') }}"
               class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all
               {{ request()->routeIs('admin.borrowings')
                    ? 'bg-indigo-600 text-white shadow-lg'
                    : 'hover:bg-white/10 text-white/80' }}">
                📦 <span x-show="sidebarOpen">Borrowings</span>
            </a>

            <a href="{{ route('admin.reports') }}"
               class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all
               {{ request()->routeIs('admin.reports')
                    ? 'bg-indigo-600 text-white shadow-lg'
                    : 'hover:bg-white/10 text-white/80' }}">
                📈 <span x-show="sidebarOpen">Reports</span>
            </a>

        </nav>

        <!-- BOTTOM -->
        <div class="p-4 border-t border-white/10 space-y-3">


            <!-- LOGOUT -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="w-full py-3 rounded-2xl bg-red-600 hover:bg-red-700
                               text-white font-semibold transition">
                    🚪 <span x-show="sidebarOpen">Logout</span>
                </button>

            </form>

        </div>

    </aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- TOP NAVBAR (IMPROVED VISIBILITY) -->
        <header class="h-24 px-6 flex items-center justify-between
                       bg-white dark:bg-slate-900
                       border-b border-gray-200 dark:border-white/10
                       shadow-md">

            <!-- TITLE -->
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                {{ $title ?? 'Admin Dashboard' }}
            </h1>

            <!-- RIGHT SIDE USER -->
            <div class="flex items-center gap-4">

                <!-- NOTIFICATION -->
                <button class="w-10 h-10 rounded-xl
                               bg-gray-100 dark:bg-white/10
                               text-gray-700 dark:text-white
                               hover:bg-gray-200 dark:hover:bg-white/20 transition">
                    🔔
                </button>

                <!-- USER BOX (IMPROVED VISIBILITY) -->
                <div class="flex items-center gap-3 px-4 py-2 rounded-2xl
                            bg-gradient-to-r from-indigo-600 to-purple-600
                            text-white shadow-lg">

                    <!-- AVATAR -->
                    <div class="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <!-- USER INFO -->
                    <div class="hidden md:block leading-tight">

                        <p class="text-sm font-bold">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-indigo-100">
                            Role: {{ auth()->user()->role ?? 'Admin' }}
                        </p>

                    </div>

                </div>

            </div>

        </header>

        <!-- CONTENT -->
        <main class="flex-1 overflow-y-auto p-6">

            <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-white/10 rounded-3xl p-6 transition-all">

                {{ $slot }}

            </div>

        </main>

    </div>

</div>

</body>
</html>