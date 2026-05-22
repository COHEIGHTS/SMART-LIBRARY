<!DOCTYPE html>
<html lang="en"
      x-data="{
            sidebarOpen: true,
            darkMode: localStorage.getItem('darkMode') === 'true',
            userDropdown: false,

            toggleDarkMode() {
                this.darkMode = !this.darkMode;
                localStorage.setItem('darkMode', this.darkMode);
            }
      }"
      x-init="$watch('darkMode', value => {
            document.documentElement.classList.toggle('dark', value);
            localStorage.setItem('darkMode', value);
      });

      document.documentElement.classList.toggle('dark', darkMode);">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Library</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 dark:bg-[#050816] text-gray-900 dark:text-white transition-all duration-500">

<div class="flex min-h-screen">

    <!-- SIDEBAR (SOLID FIXED COLOR) -->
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
                            flex items-center justify-center shadow-lg text-2xl">
                    📚
                </div>

                <div x-show="sidebarOpen" x-transition>
                    <h1 class="text-xl font-black text-white">
                        Smart Library
                    </h1>
                    <p class="text-xs text-gray-400">
                        Student Portal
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

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all
               {{ request()->routeIs('dashboard')
                    ? 'bg-indigo-600 text-white shadow-lg'
                    : 'hover:bg-white/10 text-white/80' }}">
                📊 <span x-show="sidebarOpen">Dashboard</span>
            </a>

            <a href="{{ route('books') }}"
               class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all
               {{ request()->routeIs('books')
                    ? 'bg-indigo-600 text-white shadow-lg'
                    : 'hover:bg-white/10 text-white/80' }}">
                📖 <span x-show="sidebarOpen">Browse Books</span>
            </a>

            <a href="{{ route('borrowed-books') }}"
               class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all
               {{ request()->routeIs('borrowed-books')
                    ? 'bg-indigo-600 text-white shadow-lg'
                    : 'hover:bg-white/10 text-white/80' }}">
                📦 <span x-show="sidebarOpen">Borrowed</span>
            </a>

            <a href="{{ route('history') }}"
               class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all
               {{ request()->routeIs('history')
                    ? 'bg-indigo-600 text-white shadow-lg'
                    : 'hover:bg-white/10 text-white/80' }}">
                🕒 <span x-show="sidebarOpen">History</span>
            </a>

            <a href="{{ route('notifications') }}"
               class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all
               {{ request()->routeIs('notifications')
                    ? 'bg-indigo-600 text-white shadow-lg'
                    : 'hover:bg-white/10 text-white/80' }}">
                🔔 <span x-show="sidebarOpen">Notifications</span>
            </a>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all
               {{ request()->routeIs('profile.edit')
                    ? 'bg-indigo-600 text-white shadow-lg'
                    : 'hover:bg-white/10 text-white/80' }}">
                ⚙️ <span x-show="sidebarOpen">Settings</span>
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

        <!-- TOP NAVBAR (FIXED VISIBILITY) -->
        <header class="h-24 px-6 flex items-center justify-between
                       bg-white dark:bg-slate-900
                       border-b border-gray-200 dark:border-white/10
                       shadow-md">

            <!-- TITLE -->
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                    {{ $title ?? 'Dashboard' }}
                </h1>

                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Welcome back 👋
                </p>
            </div>

            <!-- RIGHT USER SECTION -->
            <div class="flex items-center gap-4">

                <!-- NOTIFICATIONS -->
                <button class="w-10 h-10 rounded-xl
                               bg-gray-100 dark:bg-white/10
                               text-gray-700 dark:text-white
                               hover:bg-gray-200 dark:hover:bg-white/20 transition">
                    🔔
                </button>

                <!-- USER PROFILE (IMPROVED) -->
                <div class="flex items-center gap-3 px-4 py-2 rounded-2xl
                            bg-gradient-to-r from-indigo-600 to-purple-600
                            text-white shadow-lg">

                    <!-- AVATAR -->
                    <div class="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <!-- INFO -->
                    <div class="hidden md:block leading-tight">

                        <p class="text-sm font-bold">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-indigo-100">
                            Role: Student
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