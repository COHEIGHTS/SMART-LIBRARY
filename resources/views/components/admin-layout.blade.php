<!DOCTYPE html>
<html lang="en"
      x-data="{
            sidebarOpen: true,
            darkMode: localStorage.getItem('adminDarkMode') === 'true',
            adminDropdown: false
      }"
      x-init="$watch('darkMode', value => localStorage.setItem('adminDarkMode', value))"
      :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 dark:bg-[#050816] text-gray-900 dark:text-white transition-all duration-500 overflow-hidden">

    <!-- Animated Background -->
    <div class="fixed inset-0 overflow-hidden -z-10">

        <div class="absolute top-[-150px] left-[-150px] w-[450px] h-[450px]
                    bg-indigo-500/20 rounded-full blur-3xl animate-pulse">
        </div>

        <div class="absolute bottom-[-150px] right-[-150px] w-[450px] h-[450px]
                    bg-purple-500/20 rounded-full blur-3xl animate-pulse">
        </div>

        <div class="absolute top-1/2 left-1/2 w-[550px] h-[550px]
                    bg-cyan-500/10 rounded-full blur-3xl
                    -translate-x-1/2 -translate-y-1/2">
        </div>

    </div>

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside
            :class="sidebarOpen ? 'w-72' : 'w-24'"
            class="relative flex flex-col transition-all duration-300
                   backdrop-blur-2xl bg-white/10 dark:bg-white/5
                   border-r border-white/10 shadow-2xl"
        >

            <!-- Logo -->
            <div class="h-24 px-6 flex items-center justify-between border-b border-white/10">

                <div class="flex items-center gap-3">

                    <div class="w-14 h-14 rounded-2xl
                                bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500
                                flex items-center justify-center
                                text-2xl shadow-lg">
                        🛠️
                    </div>

                    <div x-show="sidebarOpen" x-transition>
                        <h1 class="text-xl font-black
                                   bg-gradient-to-r from-indigo-400 to-purple-400
                                   bg-clip-text text-transparent">
                            Admin Panel
                        </h1>

                        <p class="text-xs text-gray-400">
                            Smart Library System
                        </p>
                    </div>

                </div>

                <!-- Sidebar Toggle -->
                <button
                    @click="sidebarOpen = !sidebarOpen"
                    class="text-gray-400 hover:text-white transition"
                >
                    ☰
                </button>

            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-4 space-y-3 overflow-y-auto">

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-4 px-4 py-3 rounded-2xl
                          transition-all duration-300
                          {{ request()->routeIs('admin.dashboard')
                                ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow-lg'
                                : 'hover:bg-indigo-500/20 hover:translate-x-1 text-gray-300' }}">

                    <span class="text-xl">📊</span>

                    <span x-show="sidebarOpen" class="font-medium">
                        Dashboard
                    </span>
                </a>

                <!-- Books -->
                <a href="{{ route('admin.books') }}"
                   class="flex items-center gap-4 px-4 py-3 rounded-2xl
                          transition-all duration-300
                          {{ request()->routeIs('admin.books')
                                ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow-lg'
                                : 'hover:bg-indigo-500/20 hover:translate-x-1 text-gray-300' }}">

                    <span class="text-xl">📚</span>

                    <span x-show="sidebarOpen" class="font-medium">
                        Manage Books
                    </span>
                </a>

                <!-- Students -->
                <a href="{{ route('admin.students') }}"
                   class="flex items-center gap-4 px-4 py-3 rounded-2xl
                          transition-all duration-300
                          {{ request()->routeIs('admin.students')
                                ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow-lg'
                                : 'hover:bg-indigo-500/20 hover:translate-x-1 text-gray-300' }}">

                    <span class="text-xl">👨‍🎓</span>

                    <span x-show="sidebarOpen" class="font-medium">
                        Students
                    </span>
                </a>

                <!-- Borrowings -->
                <a href="{{ route('admin.borrowings') }}"
                   class="flex items-center gap-4 px-4 py-3 rounded-2xl
                          transition-all duration-300
                          {{ request()->routeIs('admin.borrowings')
                                ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow-lg'
                                : 'hover:bg-indigo-500/20 hover:translate-x-1 text-gray-300' }}">

                    <span class="text-xl">📦</span>

                    <span x-show="sidebarOpen" class="font-medium">
                        Borrowings
                    </span>
                </a>

                <!-- Reports -->
                <a href="{{ route('admin.reports') }}"
                   class="flex items-center gap-4 px-4 py-3 rounded-2xl
                          transition-all duration-300
                          {{ request()->routeIs('admin.reports')
                                ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow-lg'
                                : 'hover:bg-indigo-500/20 hover:translate-x-1 text-gray-300' }}">

                    <span class="text-xl">📈</span>

                    <span x-show="sidebarOpen" class="font-medium">
                        Reports
                    </span>
                </a>

            </nav>

            <!-- Bottom Actions -->
            <div class="p-4 border-t border-white/10 space-y-3">

                <!-- Theme Toggle -->
                <button
                    @click="darkMode = !darkMode"
                    class="w-full py-3 rounded-2xl
                           bg-white/10 hover:bg-white/20
                           transition-all duration-300
                           flex items-center justify-center gap-3"
                >

                    <span x-show="darkMode">☀️</span>
                    <span x-show="!darkMode">🌙</span>

                    <span x-show="sidebarOpen">
                        Toggle Theme
                    </span>

                </button>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="w-full py-3 rounded-2xl
                               bg-gradient-to-r from-red-500 to-pink-500
                               hover:scale-[1.02]
                               transition-all duration-300
                               text-white font-semibold shadow-lg"
                    >

                        <span x-show="sidebarOpen">
                            🚪 Logout
                        </span>

                        <span x-show="!sidebarOpen">
                            🚪
                        </span>

                    </button>

                </form>

            </div>

        </aside>

        <!-- Main -->
        <div class="flex-1 flex flex-col overflow-hidden">

            <!-- Navbar -->
            <header
                class="h-24 px-6 flex items-center justify-between
                       backdrop-blur-2xl bg-white/10 dark:bg-white/5
                       border-b border-white/10 shadow-lg"
            >

                <!-- Title -->
                <div>

                    <h1 class="text-3xl font-black
                               bg-gradient-to-r from-indigo-400 to-purple-400
                               bg-clip-text text-transparent">
                        {{ $title ?? 'Admin Dashboard' }}
                    </h1>

                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Manage everything professionally 🚀
                    </p>

                </div>

                <!-- Right -->
                <div class="flex items-center gap-5">

                    <!-- Search -->
                    <div class="hidden md:flex items-center
                                px-4 py-2 rounded-2xl
                                bg-white/10 border border-white/10
                                backdrop-blur-xl">

                        <span class="mr-2 text-gray-400">🔍</span>

                        <input
                            type="text"
                            placeholder="Search..."
                            class="bg-transparent border-none outline-none
                                   text-sm placeholder-gray-400"
                        >

                    </div>

                    <!-- Notifications -->
                    <button
                        class="relative w-12 h-12 rounded-2xl
                               bg-white/10 hover:bg-white/20
                               transition flex items-center justify-center"
                    >

                        🔔

                        <span class="absolute top-2 right-2
                                     w-2 h-2 bg-red-500 rounded-full animate-ping">
                        </span>

                    </button>

                    <!-- User Dropdown -->
                    <div class="relative">

                        <button
                            @click="adminDropdown = !adminDropdown"
                            class="flex items-center gap-3
                                   px-3 py-2 rounded-2xl
                                   hover:bg-white/10 transition"
                        >

                            <div class="hidden md:block text-right">

                                <h3 class="font-semibold text-sm">
                                    {{ auth()->user()->name }}
                                </h3>

                                <p class="text-xs text-gray-400">
                                    Administrator
                                </p>

                            </div>

                            <div
                                class="w-12 h-12 rounded-2xl
                                       bg-gradient-to-r from-indigo-500 to-purple-500
                                       flex items-center justify-center
                                       font-bold text-white shadow-lg"
                            >
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>

                        </button>

                        <!-- Dropdown -->
                        <div
                            x-show="adminDropdown"
                            @click.away="adminDropdown = false"
                            x-transition
                            class="absolute right-0 mt-4 w-64 rounded-3xl
                                   backdrop-blur-2xl bg-white/10 dark:bg-white/5
                                   border border-white/10 shadow-2xl overflow-hidden z-50"
                        >

                            <!-- User Info -->
                            <div class="p-5 border-b border-white/10">

                                <h3 class="font-bold">
                                    {{ auth()->user()->name }}
                                </h3>

                                <p class="text-sm text-gray-400">
                                    Administrator
                                </p>

                            </div>

                            <!-- Menu -->
                            <div class="p-2">

                                <a href="{{ route('profile.edit') }}"
                                   class="flex items-center gap-3
                                          px-4 py-3 rounded-2xl
                                          hover:bg-white/10 transition">

                                    👤 Update Profile
                                </a>

                                <a href="{{ route('admin.dashboard') }}"
                                   class="flex items-center gap-3
                                          px-4 py-3 rounded-2xl
                                          hover:bg-white/10 transition">

                                    📊 Dashboard
                                </a>

                                <!-- Logout -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button
                                        type="submit"
                                        class="w-full text-left flex items-center gap-3
                                               px-4 py-3 rounded-2xl
                                               hover:bg-red-500/20
                                               text-red-400 transition"
                                    >

                                        🚪 Logout
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-6">

                <!-- Main Glass Container -->
                <div
                    class="rounded-3xl p-6 min-h-full
                           backdrop-blur-2xl
                           bg-white/10 dark:bg-white/5
                           border border-white/10
                           shadow-[0_0_40px_rgba(99,102,241,0.15)]"
                >

                    {{ $slot }}

                </div>

            </main>

        </div>

    </div>

</body>
</html>