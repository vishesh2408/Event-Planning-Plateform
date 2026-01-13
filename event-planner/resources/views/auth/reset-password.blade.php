<x-guest-layout>
    <div class="flex items-center justify-center">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <h1 class="text-5xl font-bold tracking-wider mb-2">
                    <span class="text-white">EVENT</span><span class="text-pink-500">LY</span>
                </h1>
                <p class="text-slate-400 text-sm">Create New Password</p>
            </div>

            <!-- Glass container -->
            <div class="glass-dark p-8 rounded-3xl border border-white/5">
                <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
                    @csrf

                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- Email Address -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" class="text-slate-200" />
                        <x-text-input id="email" 
                            class="block mt-2 w-full px-6 py-4 bg-white/5 border border-white/10 text-white placeholder-slate-400 rounded-2xl focus:border-indigo-500 focus:ring focus:ring-indigo-500/20" 
                            type="email" 
                            name="email" 
                            :value="old('email', $request->email)" 
                            required 
                            autofocus 
                            autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-slate-200" />
                        <x-text-input id="password" 
                            class="block mt-2 w-full px-6 py-4 bg-white/5 border border-white/10 text-white placeholder-slate-400 rounded-2xl focus:border-indigo-500 focus:ring focus:ring-indigo-500/20" 
                            type="password" 
                            name="password" 
                            required 
                            autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-slate-200" />
                        <x-text-input id="password_confirmation" 
                            class="block mt-2 w-full px-6 py-4 bg-white/5 border border-white/10 text-white placeholder-slate-400 rounded-2xl focus:border-indigo-500 focus:ring focus:ring-indigo-500/20"
                            type="password"
                            name="password_confirmation" 
                            required 
                            autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end">
                        <x-primary-button class="w-full justify-center px-6 py-4 bg-pink-500 hover:bg-pink-600 text-white font-semibold rounded-2xl shadow-lg shadow-pink-500/30 transition-all duration-200">
                            {{ __('Reset Password') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
