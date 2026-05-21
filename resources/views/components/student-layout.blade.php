<!DOCTYPE html>
<html lang="en"
      x-data="{
            sidebarOpen: true,
            darkMode: localStorage.getItem('darkMode') === 'true',
            userDropdown: false
      }"
      x-init="$watch('darkMode', value => localStorage.setItem('darkMode', value))"
      :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Library</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 dark:bg-[#050816] text-gray-900 dark:text-white transition-all duration-500 overflow-hidden">

    <!-- Background Glow -->
    <div class="fixed inset-0 overflow-hidden -z-10">

        <div class="absolute top-[-150px] left-[-150px] w-[400px] h-[400px]
                    bg-indigo-500/20 rounded-full blur-3xl animate-pulse">
        </div>

        <div class="absolute bottom-[-150px] right-[-150px] w-[400px] h-[400px]
                    bg-purple-500/20 rounded-full blur-3xl animate-pulse">
        </div>

        <div class="absolute top-1/2 left-1/2 w-[500px] h-[500px]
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
                   border-r border-white/10 shadow-2xl">

            <!-- Logo -->
            <div class="h-24 px-6 flex items-center justify-between border-b border-white/10">

                <div class="flex items-center gap-3">

                    <div class="w-14 h-14 rounded-2xl
                                bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500
                                flex items-center justify-center
                                shadow-lg text-2xl">
                        📚
                    </div>

                    <div x-show="sidebarOpen" x-transition>
                        <h1 class="text-xl font-black
                                   bg-gradient-to-r from-indigo-400 to-purple-400
                                   bg-clip-text text-transparent">
                            Smart Library
                        </h1>

                        <p class="text-xs text-gray-400">
                            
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
                <a href="{{ route('dashboard') }}"
                   class="group flex items-center gap-4 px-4 py-3 rounded-2xl
                          transition-all duration-300
                          hover:bg-indigo-500/20 hover:translate-x-1">

                    <span class="text-xl">📊</span>

                    <span x-show="sidebarOpen" class="font-medium">
                        Dashboard
                    </span>
                </a>

                <!-- Books -->
                <a href="{{ route('books') }}"
                   class="group flex items-center gap-4 px-4 py-3 rounded-2xl
                          transition-all duration-300
                          hover:bg-indigo-500/20 hover:translate-x-1">

                    <span class="text-xl">📖</span>

                    <span x-show="sidebarOpen" class="font-medium">
                        Browse Books
                    </span>
                </a>

                <!-- Borrowed -->
                <a href="{{ route('borrowed-books') }}"
                   class="group flex items-center gap-4 px-4 py-3 rounded-2xl
                          transition-all duration-300
                          hover:bg-indigo-500/20 hover:translate-x-1">

                    <span class="text-xl">📦</span>

                    <span x-show="sidebarOpen" class="font-medium">
                        Borrowed Books
                    </span>
                </a>

                <!-- History -->
                <a href="{{ route('history') }}"
                   class="group flex items-center gap-4 px-4 py-3 rounded-2xl
                          transition-all duration-300
                          hover:bg-indigo-500/20 hover:translate-x-1">

                    <span class="text-xl">🕒</span>

                    <span x-show="sidebarOpen" class="font-medium">
                        Borrow History
                    </span>
                </a>

                <!-- Notifications -->
                <a href="{{ route('notifications') }}"
                   class="group flex items-center gap-4 px-4 py-3 rounded-2xl
                          transition-all duration-300
                          hover:bg-indigo-500/20 hover:translate-x-1">

                    <div class="relative">
                        <span class="text-xl">🔔</span>

                        <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full animate-ping"></span>
                    </div>

                    <span x-show="sidebarOpen" class="font-medium">
                        Notifications
                    </span>
                </a>

                <!-- Settings -->
                <a href="{{ route('settings') }}"
                   class="group flex items-center gap-4 px-4 py-3 rounded-2xl
                          transition-all duration-300
                          hover:bg-indigo-500/20 hover:translate-x-1">

                    <span class="text-xl">⚙️</span>

                    <span x-show="sidebarOpen" class="font-medium">
                        Settings
                    </span>
                </a>

            </nav>

            <!-- Bottom -->
            <div class="p-4 border-t border-white/10 space-y-3">

                <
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
                       border-b border-white/10 shadow-lg">

                <!-- Title -->
                <div>

                    <h1 class="text-3xl font-black
                               bg-gradient-to-r from-indigo-400 to-purple-400
                               bg-clip-text text-transparent">
                        {{ $title ?? 'Dashboard' }}
                    </h1>

                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Welcome back 👋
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
                            placeholder="Search books..."
                            class="bg-transparent border-none outline-none
                                   text-sm placeholder-gray-400"
                        >

                    </div>

                    <!-- User -->
                    <div class="relative">

                        <button
                            @click="userDropdown = !userDropdown"
                            class="flex items-center gap-3
                                   px-3 py-2 rounded-2xl
                                   hover:bg-white/10 transition"
                        >

                            <div class="hidden md:block text-right">

                                <h3 class="font-semibold text-sm">
                                    {{ auth()->user()->name }}
                                </h3>

                                <p class="text-xs text-gray-400">
                                    Student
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
                            x-show="userDropdown"
                            @click.away="userDropdown = false"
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
                                    {{ auth()->user()->email }}
                                </p>

                            </div>

                            <!-- Menu -->
                            <div class="p-2">

                                <a href="{{ route('profile.edit') }}"
                                   class="flex items-center gap-3
                                          px-4 py-3 rounded-2xl
                                          hover:bg-white/10 transition">

                                    👤 Profile
                                </a>

                                <a href="{{ route('settings') }}"
                                   class="flex items-center gap-3
                                          px-4 py-3 rounded-2xl
                                          hover:bg-white/10 transition">

                                    ⚙️ Settings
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

                <!-- Glass Container -->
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