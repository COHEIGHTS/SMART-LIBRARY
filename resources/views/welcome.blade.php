<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: true, mobileMenu: false }"
      :class="{ 'dark': darkMode }">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Smart Library Management System</title>

    <!-- SEO -->
    <meta name="description"
        content="Modern AI-powered Smart Library Management System built with Laravel, Tailwind CSS, and Alpine.js">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .gradient-text {
            background: linear-gradient(to right, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-bg {
            background:
                radial-gradient(circle at top left, rgba(59,130,246,0.25), transparent 30%),
                radial-gradient(circle at bottom right, rgba(168,85,247,0.25), transparent 30%),
                linear-gradient(to bottom right, #020617, #0f172a, #1e293b);
        }

        .grid-pattern {
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .floating {
            animation: float 5s ease-in-out infinite;
        }

        @keyframes float {
            0%,100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }
    </style>
</head>

<body class="bg-slate-950 text-white overflow-x-hidden">

    <!-- BACKGROUND -->
    <div class="fixed inset-0 hero-bg grid-pattern -z-10"></div>

    <!-- NAVBAR -->
    <header class="sticky top-0 z-50">

        <nav class="glass border-b border-white/10">

            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="flex items-center justify-between h-20">

                    <!-- LOGO -->
                    <a href="#" class="flex items-center gap-3">

                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center shadow-lg shadow-blue-500/30">

                            <i class="bi bi-book text-white text-xl"></i>

                        </div>

                        <div>
                            <h1 class="text-xl font-bold">
                                Smart<span class="gradient-text">Library</span>
                            </h1>
                        </div>

                    </a>

                    <!-- DESKTOP MENU -->
                    <div class="hidden lg:flex items-center gap-10">

                        <a href="#features"
                            class="text-slate-300 hover:text-white transition">
                            Features
                        </a>

                        <a href="#dashboard"
                            class="text-slate-300 hover:text-white transition">
                            Dashboard
                        </a>

                        <a href="#faq"
                            class="text-slate-300 hover:text-white transition">
                            FAQs
                        </a>

                    </div>

                    <!-- BUTTONS -->
                    <div class="hidden lg:flex items-center gap-4">

                        <!-- DARK MODE -->
                        <button
                            @click="darkMode = !darkMode"
                            class="w-11 h-11 rounded-xl glass flex items-center justify-center hover:scale-105 transition">

                            <i x-show="darkMode"
                                class="bi bi-sun-fill text-yellow-400"></i>

                            <i x-show="!darkMode"
                                class="bi bi-moon-fill text-blue-400"></i>

                        </button>

                        @auth

                            <a href="{{ url('/dashboard') }}"
                                class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 to-purple-600 hover:scale-105 transition shadow-xl shadow-blue-500/30 font-semibold">

                                Dashboard

                            </a>

                        @else

                            <a href="{{ route('login') }}"
                                class="px-6 py-3 rounded-xl glass hover:bg-white/10 transition">

                                Login

                            </a>

                            @if(Route::has('register'))

                                <a href="{{ route('register') }}"
                                    class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 to-purple-600 hover:scale-105 transition shadow-xl shadow-blue-500/30 font-semibold">

                                    Get Started

                                </a>

                            @endif

                        @endauth

                    </div>

                    <!-- MOBILE MENU BUTTON -->
                    <button
                        @click="mobileMenu = !mobileMenu"
                        class="lg:hidden text-2xl">

                        <i class="bi bi-list"></i>

                    </button>

                </div>

                <!-- MOBILE MENU -->
                <div x-show="mobileMenu"
                    x-transition
                    class="lg:hidden py-6 space-y-4 border-t border-white/10">

                    <a href="#features" class="block text-slate-300">
                        Features
                    </a>

                    <a href="#dashboard" class="block text-slate-300">
                        Dashboard
                    </a>

                    <a href="#faq" class="block text-slate-300">
                        FAQs
                    </a>

                </div>

            </div>

        </nav>

    </header>

    <!-- HERO -->
    <section class="relative min-h-screen flex items-center">

        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20">

            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <!-- LEFT -->
                <div>

                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass mb-6">

                        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>

                        <span class="text-sm text-slate-300">
                            AI Powered Library Platform
                        </span>

                    </div>

                    <h1 class="text-5xl md:text-7xl font-black leading-tight">

                        Smart &
                        <span class="gradient-text">
                            Modern
                        </span>

                        Library Management

                    </h1>

                    <p class="mt-6 text-slate-300 text-lg leading-8 max-w-2xl">

                        Manage books, students, borrowing requests,
                        reports, approvals, and notifications
                        with one powerful digital library system.

                    </p>

                    <!-- BUTTONS -->
                    <div class="flex flex-wrap gap-5 mt-10">

                        @auth

                            <a href="{{ url('/dashboard') }}"
                                class="px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-500 to-purple-600 font-semibold hover:scale-105 transition shadow-2xl shadow-blue-500/30">

                                Open Dashboard

                            </a>

                        @else

                            <a href="{{ route('register') }}"
                                class="px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-500 to-purple-600 font-semibold hover:scale-105 transition shadow-2xl shadow-blue-500/30">

                                Get Started

                            </a>

                            <a href="{{ route('login') }}"
                                class="px-8 py-4 rounded-2xl glass hover:bg-white/10 transition">

                                Login

                            </a>

                        @endauth

                    </div>

                    <!-- STATS -->
                    <div class="grid grid-cols-3 gap-4 mt-12">

                        <div class="glass rounded-3xl p-5 text-center">

                            <h2 class="text-4xl font-black gradient-text">
                                10K+
                            </h2>

                            <p class="text-slate-400 mt-2 text-sm">
                                Books
                            </p>

                        </div>

                        <div class="glass rounded-3xl p-5 text-center">

                            <h2 class="text-4xl font-black gradient-text">
                                5K+
                            </h2>

                            <p class="text-slate-400 mt-2 text-sm">
                                Students
                            </p>

                        </div>

                        <div class="glass rounded-3xl p-5 text-center">

                            <h2 class="text-4xl font-black gradient-text">
                                99%
                            </h2>

                            <p class="text-slate-400 mt-2 text-sm">
                                Efficiency
                            </p>

                        </div>

                    </div>

                </div>

                <!-- RIGHT -->
                <div class="relative floating">

                    <div class="glass rounded-[35px] p-6 shadow-2xl shadow-blue-500/20">

                        <div class="bg-slate-900 rounded-3xl overflow-hidden border border-white/10">

                            <!-- TOP -->
                            <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">

                                <div>

                                    <h3 class="font-bold">
                                        Library Dashboard
                                    </h3>

                                    <p class="text-sm text-slate-400">
                                        Smart Analytics
                                    </p>

                                </div>

                                <div class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></div>

                            </div>

                            <!-- BODY -->
                            <div class="p-6 space-y-6">

                                <div class="grid grid-cols-2 gap-4">

                                    <div class="bg-slate-800 rounded-2xl p-5">

                                        <p class="text-slate-400 text-sm">
                                            Borrowed Books
                                        </p>

                                        <h2 class="text-3xl font-bold mt-2">
                                            245
                                        </h2>

                                    </div>

                                    <div class="bg-slate-800 rounded-2xl p-5">

                                        <p class="text-slate-400 text-sm">
                                            Pending Requests
                                        </p>

                                        <h2 class="text-3xl font-bold mt-2">
                                            19
                                        </h2>

                                    </div>

                                </div>

                                <!-- LIST -->
                                <div class="space-y-4">

                                    <div class="flex items-center justify-between bg-slate-800 rounded-2xl p-4">

                                        <div>

                                            <h4 class="font-semibold">
                                                Introduction to AI
                                            </h4>

                                            <p class="text-sm text-slate-400">
                                                Borrow Request
                                            </p>

                                        </div>

                                        <span class="px-3 py-1 rounded-full bg-green-500/20 text-green-400 text-sm">

                                            Approved

                                        </span>

                                    </div>

                                    <div class="flex items-center justify-between bg-slate-800 rounded-2xl p-4">

                                        <div>

                                            <h4 class="font-semibold">
                                                Database Systems
                                            </h4>

                                            <p class="text-sm text-slate-400">
                                                Return Pending
                                            </p>

                                        </div>

                                        <span class="px-3 py-1 rounded-full bg-yellow-500/20 text-yellow-400 text-sm">

                                            Pending

                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- FEATURES -->
    <section id="features" class="py-20">

        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="text-center max-w-3xl mx-auto">

                <span class="text-blue-400 font-semibold uppercase tracking-widest">
                    FEATURES
                </span>

                <h2 class="text-5xl font-black mt-4">
                    Powerful Library Features
                </h2>

                <p class="mt-5 text-slate-400 text-lg">
                    Smart tools for students and administrators.
                </p>

            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mt-16">

                @php
                    $features = [
                        ['icon' => 'bi-book', 'title' => 'Book Management'],
                        ['icon' => 'bi-arrow-repeat', 'title' => 'Borrow & Return'],
                        ['icon' => 'bi-bar-chart', 'title' => 'Analytics Dashboard'],
                        ['icon' => 'bi-file-earmark-pdf', 'title' => 'PDF Reports'],
                        ['icon' => 'bi-bell', 'title' => 'Notifications'],
                        ['icon' => 'bi-shield-lock', 'title' => 'Secure Authentication'],
                    ];
                @endphp

                @foreach($features as $feature)

                    <div class="glass rounded-3xl p-8 hover:-translate-y-2 transition duration-300">

                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center mb-6">

                            <i class="bi {{ $feature['icon'] }} text-2xl"></i>

                        </div>

                        <h3 class="text-2xl font-bold mb-4">
                            {{ $feature['title'] }}
                        </h3>

                        <p class="text-slate-400 leading-7">
                            Modern tools for efficient digital
                            library management.
                        </p>

                    </div>

                @endforeach

            </div>

        </div>

    </section>

    <!-- FAQ -->
    <section id="faq" class="py-20">

        <div class="max-w-4xl mx-auto px-6">

            <div class="text-center mb-14">

                <span class="text-blue-400 uppercase tracking-widest font-semibold">
                    FAQS
                </span>

                <h2 class="text-5xl font-black mt-4">
                    Frequently Asked Questions
                </h2>

            </div>

            <div class="space-y-5">

                <div class="glass rounded-3xl p-8">

                    <h3 class="text-xl font-bold">
                        Is the system secure?
                    </h3>

                    <p class="text-slate-400 mt-3">
                        Yes. The system uses Laravel authentication
                        and role-based access control.
                    </p>

                </div>

                <div class="glass rounded-3xl p-8">

                    <h3 class="text-xl font-bold">
                        Can students borrow books online?
                    </h3>

                    <p class="text-slate-400 mt-3">
                        Yes. Students can request and return books digitally.
                    </p>

                </div>

                <div class="glass rounded-3xl p-8">

                    <h3 class="text-xl font-bold">
                        Can admins generate reports?
                    </h3>

                    <p class="text-slate-400 mt-3">
                        Yes. Admins can generate downloadable PDF reports.
                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- CTA -->
    <section class="py-20">

        <div class="max-w-6xl mx-auto px-6">

            <div class="glass rounded-[40px] p-14 text-center relative overflow-hidden">

                <div class="absolute w-96 h-96 bg-blue-500/20 blur-[120px] -top-20 -right-20"></div>

                <div class="relative z-10">

                    <h2 class="text-5xl font-black leading-tight">

                        Start Managing Your
                        <span class="gradient-text">
                            Library Smarter
                        </span>

                    </h2>

                    <p class="mt-6 text-slate-400 text-lg max-w-3xl mx-auto">

                        A modern digital library platform built with Laravel,
                        Tailwind CSS, and Alpine.js.

                    </p>

                    <div class="mt-10 flex justify-center gap-5 flex-wrap">

                        @auth

                            <a href="{{ url('/dashboard') }}"
                                class="px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-500 to-purple-600 font-semibold hover:scale-105 transition shadow-2xl shadow-blue-500/30">

                                Open Dashboard

                            </a>

                        @else

                            <a href="{{ route('register') }}"
                                class="px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-500 to-purple-600 font-semibold hover:scale-105 transition shadow-2xl shadow-blue-500/30">

                                Create Account

                            </a>

                            <a href="{{ route('login') }}"
                                class="px-8 py-4 rounded-2xl glass hover:bg-white/10 transition">

                                Login

                            </a>

                        @endauth

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="border-t border-white/10 py-8">

        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">

            <div>

                <h3 class="text-2xl font-bold">
                    Smart<span class="gradient-text">Library</span>
                </h3>

                <p class="text-slate-500 mt-2">
                    Modern AI-powered Library Management System
                </p>

            </div>

            <div class="flex gap-6 text-slate-400">

                <a href="#" class="hover:text-white transition">
                    Features
                </a>

                <a href="#" class="hover:text-white transition">
                    FAQs
                </a>

                <a href="#" class="hover:text-white transition">
                    Contact
                </a>

            </div>

            <div class="text-slate-500 text-sm">
                © {{ date('Y') }} Smart Library Management System|MAITHYA NDAVI 
            </div>

        </div>

    </footer>

</body>
</html>