<x-guest-layout>
    <div 
        x-data="{ darkMode: true, showPassword: false }"
        :class="darkMode ? 'dark' : ''"
        class="min-h-screen relative overflow-hidden bg-slate-100 dark:bg-[#050816] transition duration-500"
    >

        <!-- Animated Background -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-[-100px] left-[-100px] w-96 h-96 bg-indigo-500/30 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-[-120px] right-[-100px] w-96 h-96 bg-purple-500/20 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute top-1/2 left-1/2 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
        </div>

        <!-- Dark Mode Toggle -->
       

        <!-- Main Container -->
        <div class="relative z-10 flex items-center justify-center min-h-screen px-4 py-10">

            <!-- Card -->
            <div 
                class="w-full max-w-md rounded-3xl border border-white/20 bg-white/10 dark:bg-white/5 backdrop-blur-2xl shadow-[0_0_60px_rgba(99,102,241,0.25)] p-8 text-gray-900 dark:text-white transition-all duration-500"
            >

                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="w-20 h-20 mx-auto rounded-3xl bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center text-3xl shadow-2xl animate-bounce">
                        🚀
                    </div>

                    <h1 class="mt-5 text-4xl font-black tracking-tight bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                        Welcome Back
                    </h1>

                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                        Sign in to your futuristic SaaS dashboard
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status 
                    class="mb-4 text-green-400 text-sm" 
                    :status="session('status')" 
                />

                <!-- Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-200">
                            Email Address
                        </label>

                        <div class="relative group">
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
                                autocomplete="username"
                                placeholder="you@example.com"
                                class="w-full pl-12 pr-4 py-3 rounded-2xl bg-white/20 dark:bg-white/10 border border-white/20 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500 outline-none transition-all duration-300 text-gray-900 dark:text-white placeholder-gray-400"
                            >
                        </div>

                        <x-input-error 
                            :messages="$errors->get('email')" 
                            class="mt-2 text-red-400 text-sm" 
                        />
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-200">
                            Password
                        </label>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                🔒
                            </span>

                            <input
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="w-full pl-12 pr-12 py-3 rounded-2xl bg-white/20 dark:bg-white/10 border border-white/20 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500 outline-none transition-all duration-300 text-gray-900 dark:text-white placeholder-gray-400"
                            >

                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-indigo-400 transition"
                            >
                                <span x-show="!showPassword">👁️</span>
                                <span x-show="showPassword">🙈</span>
                            </button>
                        </div>

                        <x-input-error 
                            :messages="$errors->get('password')" 
                            class="mt-2 text-red-400 text-sm" 
                        />
                    </div>

                    <!-- Options -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2 text-gray-600 dark:text-gray-300">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="rounded border-gray-400 bg-transparent text-indigo-500 focus:ring-indigo-500"
                            >

                            Remember me
                        </label>

                        @if (Route::has('password.request'))
                            <a
                                href="{{ route('password.request') }}"
                                class="text-indigo-400 hover:text-indigo-300 transition font-medium"
                            >
                                Forgot Password?
                            </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <button
                        type="submit"
                        class="relative overflow-hidden w-full py-3 rounded-2xl bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white font-bold shadow-xl hover:scale-[1.02] hover:shadow-indigo-500/40 transition-all duration-300"
                    >
                        <span class="relative z-10">
                            Sign In
                        </span>

                        <div class="absolute inset-0 bg-white/10 opacity-0 hover:opacity-100 transition"></div>
                    </button>

                    <!-- Divider -->
                    <div class="flex items-center gap-4">
                        <div class="flex-1 h-px bg-white/20"></div>
                        <span class="text-xs uppercase tracking-widest text-gray-400">
                            OR
                        </span>
                        <div class="flex-1 h-px bg-white/20"></div>
                    </div>

                    <!-- Register -->
                    <div class="text-center">
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            Don’t have an account?

                            <a
                                href="{{ route('register') }}"
                                class="font-semibold text-indigo-400 hover:text-indigo-300 transition"
                            >
                                Create Account
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>