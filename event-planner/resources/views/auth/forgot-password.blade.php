<x-guest-layout>
    <div class="flex items-center justify-center">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <h1 class="text-5xl font-bold tracking-wider mb-2">
                    <span class="text-white">EVENT</span><span class="text-pink-500">LY</span>
                </h1>
                <p class="text-slate-400 text-sm">Reset Your Password</p>
            </div>

            <!-- Glass container -->
            <div class="glass-dark p-8 rounded-3xl border border-white/5">
                <div class="mb-6 text-sm text-slate-300">
                    {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" class="text-slate-200" />
                        <x-text-input id="email" 
                            class="block mt-2 w-full px-6 py-4 bg-white/5 border border-white/10 text-white placeholder-slate-400 rounded-2xl focus:border-indigo-500 focus:ring focus:ring-indigo-500/20" 
                            type="email" 
                            name="email" 
                            :value="old('email')" 
                            required 
                            autofocus />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end">
                        <x-primary-button class="w-full justify-center px-6 py-4 bg-pink-500 hover:bg-pink-600 text-white font-semibold rounded-2xl shadow-lg shadow-pink-500/30 transition-all duration-200">
                            {{ __('Email Password Reset Link') }}
                        </x-primary-button>
                    </div>
                </form>

                <div class="mt-6 text-center">
                    <a href="{{ route('login') }}" class="text-sm text-indigo-400 hover:text-indigo-300 transition-colors">
                        Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
