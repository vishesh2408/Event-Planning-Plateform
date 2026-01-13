<x-guest-layout>
  <div class="flex items-center justify-center">
    <div class="w-full max-w-md">
      <!-- Logo -->
      <div class="text-center mb-8">
        <h1 class="text-5xl font-bold tracking-wider mb-2">
          <span class="text-white">EVENT</span><span class="text-pink-500">LY</span>
        </h1>
        <p class="text-slate-400 text-sm">Welcome Back</p>
      </div>

      <div class="glass-dark p-8 rounded-3xl border-2 border-indigo-500/50 shadow-lg shadow-indigo-500/10">

        <!-- session status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

          <div>
            <label for="email" class="block text-sm font-bold text-slate-200 mb-2">Email</label>
            <input id="email" name="email" type="email" required autofocus class="form-input w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-slate-400 focus:border-indigo-500 focus:ring focus:ring-indigo-500/20 outline-none transition-all" value="{{ old('email') }}" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
          </div>

          <div>
            <label for="password" class="block text-sm font-bold text-slate-200 mb-2">Password</label>
            <input id="password" name="password" type="password" required class="form-input w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-slate-400 focus:border-indigo-500 focus:ring focus:ring-indigo-500/20 outline-none transition-all" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
          </div>

          <div class="flex justify-between items-center text-sm">
            <label class="flex items-center">
              <input id="remember_me" type="checkbox" class="rounded border-white/20 bg-white/5 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember" checked>
              <span class="ml-2 text-sm text-slate-300">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
              <a class="text-sm text-indigo-400 hover:text-indigo-300 transition-colors" href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
            @endif
          </div>

          <div>
            <button type="submit" class="w-full justify-center px-6 py-4 bg-pink-500 hover:bg-pink-600 text-white font-semibold rounded-2xl shadow-lg shadow-pink-500/30 transition-all duration-200">{{ __('Log in') }}</button>
          </div>
        </form>

        <div class="mt-6 text-center">
          <p class="text-sm text-slate-400">
            Don't have an account? <a href="{{ route('register') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">Create account</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</x-guest-layout>
