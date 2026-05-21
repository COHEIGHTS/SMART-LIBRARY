<x-guest-layout>
    <div
        x-data="{ darkMode: true }"
        :class="darkMode ? 'dark' : ''"
        class="min-h-screen relative overflow-hidden bg-slate-100 dark:bg-[#050816] transition duration-500"
    >

        <!-- Animated Background -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-[-100px] left-[-100px] w-96 h-96 bg-indigo-500/30 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-[-100px] right-[-100px] w-96 h-96 bg-purple-500/20 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute top-1/2 left-1/2 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
        </div>

        <!-- Theme Toggle -->
        <button
            @click="darkMode = !darkMode"
            class="absolute top-6 right-6 z-50 px-4 py-2 rounded-xl backdrop-blur-xl bg-white/10 border border-white/20 text-sm text-white hover:scale-105 transition"
        >
            <span x-show="darkMode">☀️ Light</span>
            <span x-show="!darkMode">🌙 Dark</span>
        </button>

        <!-- Main Container -->
        <div class="relative z-10 flex items-center justify-center min-h-screen px-4 py-10">

            <!-- Card -->
            <div
                class="w-full max-w-md rounded-3xl border border-white/20 bg-white/10 dark:bg-white/5 backdrop-blur-2xl shadow-[0_0_60px_rgba(99,102,241,0.25)] p-8 text-gray-900 dark:text-white transition-all duration-500"
            >

                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="w-20 h-20 mx-auto rounded-3xl bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center text-3xl shadow-2xl animate-bounce">
                        🔑
                    </div>

                    <h1 class="mt-5 text-4xl font-black tracking-tight bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                        Forgot Password
                    </h1>

                    <p class="mt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                        No worries. Enter your email address and we’ll send you a secure password reset link.
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status
                    class="mb-4 text-sm text-green-400"
                    :status="session('status')"
                />

                <!-- Form -->
                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-200">
                            Email Address
                        </label>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                ✉️
                            </span>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                placeholder="you@example.com"
                                class="w-full pl-12 pr-4 py-3 rounded-2xl bg-white/20 dark:bg-white/10 border border-white/20 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500 outline-none transition-all duration-300 text-gray-900 dark:text-white placeholder-gray-400"
                            >
                        </div>

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2 text-red-400 text-sm"
                        />
                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="relative overflow-hidden w-full py-3 rounded-2xl bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white font-bold shadow-xl hover:scale-[1.02] hover:shadow-indigo-500/40 transition-all duration-300"
                    >
                        <span class="relative z-10">
                            Send Reset Link
                        </span>

                        <div class="absolute inset-0 bg-white/10 opacity-0 hover:opacity-100 transition"></div>
                    </button>

                    <!-- Back to Login -->
                    <div class="text-center pt-2">
                        <a
                            href="{{ route('login') }}"
                            class="text-sm font-medium text-indigo-400 hover:text-indigo-300 transition"
                        >
                            ← Back to Login
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-guest-layout>