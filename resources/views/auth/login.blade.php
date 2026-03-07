<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 p-4">
        <div class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden flex" style="min-height: 520px;">

            <!-- Left Panel -->
            <div class="w-5/12 relative flex flex-col items-center justify-between p-10 overflow-hidden"
                style="background: linear-gradient(135deg, #4f8ef7 0%, #3a6ee8 40%, #2855d8 100%); border-radius: 1.5rem; margin: 12px; min-height: 480px;">

                <!-- Decorative circles -->
                <div class="absolute -top-16 -left-16 w-56 h-56 rounded-full opacity-20"
                    style="background: rgba(255,255,255,0.3);"></div>
                <div class="absolute -bottom-10 -right-10 w-44 h-44 rounded-full opacity-10"
                    style="background: rgba(255,255,255,0.4);"></div>

                <!-- Storefront Icon -->
                <div class="flex-1 flex items-center justify-center w-full z-10 mt-4">
                    <span class="material-symbols-outlined"
                        style="font-size: 140px; color: rgba(255,255,255,0.9); filter: drop-shadow(0 8px 24px rgba(0,0,0,0.2)); font-variation-settings: 'FILL' 1, 'wght' 300;">
                        storefront
                    </span>
                </div>

                <!-- Tagline -->
                <!-- <p class="z-10 text-white text-lg font-semibold text-center tracking-wide pb-2"
                    style="font-family: 'Public Sans', sans-serif; text-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                    Manage your system the best way
                </p> -->
            </div>

            <!-- Right Panel -->
            <div class="flex-1 flex flex-col items-center justify-center px-12 py-10">
                <div class="w-full max-w-sm">

                    <!-- Title -->
                    <h1 class="text-3xl font-bold text-gray-800 text-center mb-2"
                        style="font-family: 'Public Sans', sans-serif; letter-spacing: -0.5px;">
                        System Management
                    </h1>
                    <p class="text-gray-400 text-center text-sm mb-8">Sign in to your account</p>

                    <!-- Validation Errors -->
                    <x-validation-errors class="mb-4 text-sm text-red-600" />

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="mb-4 text-sm font-medium text-green-600">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Username -->
                        <div class="mb-4">
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Username"
                                required autofocus
                                class="w-full px-4 py-3 rounded-xl text-sm text-gray-700 outline-none transition-all duration-200"
                                style="background: #f0f2f5; border: 2px solid transparent; font-family: 'Public Sans', sans-serif;"
                                onfocus="this.style.borderColor='#4482FF'; this.style.background='#fff';"
                                onblur="this.style.borderColor='transparent'; this.style.background='#f0f2f5';"
                            >
                        </div>

                        <!-- Password -->
                        <div class="mb-6">
                            <input
                                type="password"
                                name="password"
                                placeholder="Password"
                                required
                                class="w-full px-4 py-3 rounded-xl text-sm text-gray-700 outline-none transition-all duration-200"
                                style="background: #f0f2f5; border: 2px solid transparent; font-family: 'Public Sans', sans-serif;"
                                onfocus="this.style.borderColor='#4482FF'; this.style.background='#fff';"
                                onblur="this.style.borderColor='transparent'; this.style.background='#f0f2f5';"
                            >
                        </div>

                        <!-- Remember Me (optional, hidden but functional) -->
                        <input type="hidden" name="remember" value="1">

                        <!-- Sign In Button -->
                        <button type="submit"
                            class="w-full py-3 rounded-xl text-white font-semibold text-sm tracking-wide transition-all duration-200"
                            style="background: linear-gradient(135deg, #4f8ef7, #3a6ee8); font-family: 'Public Sans', sans-serif; box-shadow: 0 4px 15px rgba(68,130,255,0.4);"
                            onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 20px rgba(68,130,255,0.5)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(68,130,255,0.4)';">
                            Sign In
                        </button>

                        <!-- Forgot Password
                        @if (Route::has('password.request'))
                            <div class="text-center mt-4">
                                <a href="{{ route('password.request') }}"
                                    class="text-xs text-gray-400 hover:text-blue-500 transition-colors">
                                    Forgot your password?
                                </a>
                            </div>
                        @endif -->

                    </form>
                </div>
            </div>

        </div>
    </div>
</x-guest-layout>