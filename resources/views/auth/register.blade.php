<x-guest-layout>
    <div
        x-data="{
            darkMode: true,
            showPassword: false,
            showConfirmPassword: false,
            password: '',

            get strength() {
                let score = 0;

                if (this.password.length >= 8) score++;
                if (/[A-Z]/.test(this.password)) score++;
                if (/[a-z]/.test(this.password)) score++;
                if (/[0-9]/.test(this.password)) score++;
                if (/[^A-Za-z0-9]/.test(this.password)) score++;

                return score;
            },

            get strengthText() {
                if (this.strength <= 1) return 'Weak Password';
                if (this.strength <= 3) return 'Medium Password';
                if (this.strength == 4) return 'Strong Password';
                return 'Very Strong Password';
            },

            get strengthWidth() {
                return ['0%', '20%', '50%', '70%', '90%', '100%'][this.strength];
            },

            get strengthColor() {
                return [
                    'bg-gray-500',
                    'bg-red-500',
                    'bg-yellow-500',
                    'bg-blue-500',
                    'bg-green-500',
                    'bg-emerald-500'
                ][this.strength];
            }
        }"
        :class="darkMode ? 'dark' : ''"
        class="min-h-screen relative overflow-hidden bg-slate-100 dark:bg-[#050816] transition duration-500"
    >

        <!-- Animated Background -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-[-100px] left-[-100px] w-96 h-96 bg-indigo-500/30 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-[-100px] right-[-100px] w-96 h-96 bg-purple-500/20 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute top-1/2 left-1/2 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
        </div>

        <!-- T

        <!-- Container -->
        <div class="relative z-10 flex items-center justify-center min-h-screen px-4 py-10">

            <!-- Card -->
            <div
                class="w-full max-w-lg rounded-3xl border border-white/20 bg-white/10 dark:bg-white/5 backdrop-blur-2xl shadow-[0_0_60px_rgba(99,102,241,0.25)] p-8 text-gray-900 dark:text-white transition-all duration-500"
            >

                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="w-20 h-20 mx-auto rounded-3xl bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center text-3xl shadow-2xl animate-bounce">
                        🚀
                    </div>

                    <h1 class="mt-5 text-4xl font-black tracking-tight bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                        Create Account
                    </h1>

                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                        Join the futuristic SaaS experience today
                    </p>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-200">
                            Full Name
                        </label>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                👤
                            </span>

                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="John Doe"
                                class="w-full pl-12 pr-4 py-3 rounded-2xl bg-white/20 dark:bg-white/10 border border-white/20 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500 outline-none transition-all duration-300 text-gray-900 dark:text-white placeholder-gray-400"
                            >
                        </div>

                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400 text-sm" />
                    </div>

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
                                autocomplete="username"
                                placeholder="you@example.com"
                                class="w-full pl-12 pr-4 py-3 rounded-2xl bg-white/20 dark:bg-white/10 border border-white/20 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500 outline-none transition-all duration-300 text-gray-900 dark:text-white placeholder-gray-400"
                            >
                        </div>

                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-sm" />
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
                                autocomplete="new-password"
                                x-model="password"
                                placeholder="Create strong password"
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

                        <!-- Strength -->
                        <div class="mt-4">
                            <div class="w-full h-2 bg-white/10 rounded-full overflow-hidden">
                                <div
                                    :class="strengthColor"
                                    class="h-2 rounded-full transition-all duration-500"
                                    :style="'width:' + strengthWidth"
                                ></div>
                            </div>

                            <p
                                class="mt-2 text-sm font-medium text-gray-700 dark:text-gray-300"
                                x-text="strengthText"
                            ></p>
                        </div>

                        <!-- Rules -->
                        <div class="mt-4 space-y-2 text-sm">

                            <div :class="password.length >= 8 ? 'text-green-400' : 'text-red-400'">
                                <span x-text="password.length >= 8 ? '✅' : '❌'"></span>
                                At least 8 characters
                            </div>

                            <div :class="/[A-Z]/.test(password) ? 'text-green-400' : 'text-red-400'">
                                <span x-text="/[A-Z]/.test(password) ? '✅' : '❌'"></span>
                                One uppercase letter
                            </div>

                            <div :class="/[a-z]/.test(password) ? 'text-green-400' : 'text-red-400'">
                                <span x-text="/[a-z]/.test(password) ? '✅' : '❌'"></span>
                                One lowercase letter
                            </div>

                            <div :class="/[0-9]/.test(password) ? 'text-green-400' : 'text-red-400'">
                                <span x-text="/[0-9]/.test(password) ? '✅' : '❌'"></span>
                                One number
                            </div>

                            <div :class="/[^A-Za-z0-9]/.test(password) ? 'text-green-400' : 'text-red-400'">
                                <span x-text="/[^A-Za-z0-9]/.test(password) ? '✅' : '❌'"></span>
                                One special character
                            </div>

                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-sm" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-200">
                            Confirm Password
                        </label>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                🔐
                            </span>

                            <input
                                id="password_confirmation"
                                :type="showConfirmPassword ? 'text' : 'password'"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Confirm password"
                                class="w-full pl-12 pr-12 py-3 rounded-2xl bg-white/20 dark:bg-white/10 border border-white/20 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500 outline-none transition-all duration-300 text-gray-900 dark:text-white placeholder-gray-400"
                            >

                            <button
                                type="button"
                                @click="showConfirmPassword = !showConfirmPassword"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-indigo-400 transition"
                            >
                                <span x-show="!showConfirmPassword">👁️</span>
                                <span x-show="showConfirmPassword">🙈</span>
                            </button>
                        </div>

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400 text-sm" />
                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="relative overflow-hidden w-full py-3 rounded-2xl bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white font-bold shadow-xl hover:scale-[1.02] hover:shadow-indigo-500/40 transition-all duration-300"
                    >
                        <span class="relative z-10">
                            Create Account
                        </span>

                        <div class="absolute inset-0 bg-white/10 opacity-0 hover:opacity-100 transition"></div>
                    </button>

                    <!-- Footer -->
                    <div class="text-center pt-4">
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            Already have an account?

                            <a
                                href="{{ route('login') }}"
                                class="font-semibold text-indigo-400 hover:text-indigo-300 transition"
                            >
                                Login
                            </a>
                        </p>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-guest-layout>