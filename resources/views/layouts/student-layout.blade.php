<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Library</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-900 text-white flex flex-col shadow-xl">

            <!-- Logo -->
            <div class="p-6 text-2xl font-bold border-b border-indigo-800">
                📚 Smart Library
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-4 space-y-2">

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-700 transition">
                    📊 Dashboard
                </a>

                <a href="{{ route('books') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-700 transition">
                    📖 Browse Books
                </a>

                <a href="{{ route('borrowed-books') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-700 transition">
                    📦 Borrowed Books
                </a>

                <a href="{{ route('history') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-700 transition">
                    🕒 Borrow History
                </a>

                <a href="{{ route('notifications') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-700 transition">
                    🔔 Notifications
                </a>

                <a href="{{ route('settings') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-700 transition">
                    ⚙️ Settings
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-700 transition">
                    👤 Profile
                </a>

            </nav>

        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <!-- Top Navbar -->
            <header class="bg-white shadow px-6 py-4 flex justify-between items-center">

                <h1 class="text-2xl font-bold text-gray-800">
                    {{ $title ?? 'Dashboard' }}
                </h1>

                <div class="flex items-center gap-4">

                    <span class="text-gray-700 font-medium hidden md:block">
                        {{ auth()->user()->name }}
                    </span>

                    <!-- Dropdown -->
                    <div class="relative group">

                        <button class="w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </button>

                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg hidden group-hover:block z-50 overflow-hidden">

                            <a href="{{ route('profile.edit') }}"
                               class="block px-4 py-3 text-gray-700 hover:bg-gray-100 transition">
                                👤 Update Profile
                            </a>

                            <a href="{{ route('settings') }}"
                               class="block px-4 py-3 text-gray-700 hover:bg-gray-100 transition">
                                ⚙️ Settings
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit"
                                        class="w-full text-left px-4 py-3 text-red-600 hover:bg-red-50 transition">
                                    🚪 Logout
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            </header>

            <!-- Page Content -->
            <main class="p-6">
                {{ $slot }}
            </main>

        </div>

    </div>

</body>
</html>