<x-guest-layout>
  <div class="flex items-center justify-center">
    <div class="w-full max-w-md">
      <!-- Logo -->
      <div class="text-center mb-8">
        <h1 class="text-5xl font-bold tracking-wider mb-2">
          <span class="text-white">EVENT</span><span class="text-pink-500">LY</span>
        </h1>
        <p class="text-slate-400 text-sm">Create Your Account</p>
      </div>

      <div class="glass-dark p-8 rounded-3xl border-2 border-indigo-500/50 shadow-lg shadow-indigo-500/10">
        <form method="POST" action="{{ route('register') }}" class="space-y-6">
          @csrf

          <div>
            <label for="name" class="block text-sm font-bold text-slate-200 mb-2">Name</label>
            <input id="name" name="name" type="text" required autofocus class="form-input w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-slate-400 focus:border-indigo-500 focus:ring focus:ring-indigo-500/20 outline-none transition-all" value="{{ old('name') }}" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
          </div>

          <div>
            <label for="email" class="block text-sm font-bold text-slate-200 mb-2">Email</label>
            <input id="email" name="email" type="email" required class="form-input w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-slate-400 focus:border-indigo-500 focus:ring focus:ring-indigo-500/20 outline-none transition-all" value="{{ old('email') }}" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
          </div>

          <div>
            <label for="password" class="block text-sm font-bold text-slate-200 mb-2">Password</label>
            <input id="password" name="password" type="password" required class="form-input w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-slate-400 focus:border-indigo-500 focus:ring focus:ring-indigo-500/20 outline-none transition-all" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
          </div>

          <div>
            <label for="password_confirmation" class="block text-sm font-bold text-slate-200 mb-2">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="form-input w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-slate-400 focus:border-indigo-500 focus:ring focus:ring-indigo-500/20 outline-none transition-all" />
          </div>

          <div>
            <label for="role" class="block text-sm font-bold text-slate-200 mb-2">Register as</label>
            <select id="role" name="role" class="w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white focus:border-indigo-500 focus:ring focus:ring-indigo-500/20 outline-none transition-all">
              <option value="guest" class="bg-slate-800">Guest</option>
              <option value="admin" class="bg-slate-800">Admin</option>
            </select>
          </div>

          <div>
            <button type="submit" class="w-full justify-center px-6 py-4 bg-pink-500 hover:bg-pink-600 text-white font-semibold rounded-2xl shadow-lg shadow-pink-500/30 transition-all duration-200">Register</button>
          </div>
        </form>

        <div class="mt-6 text-center">
          <p class="text-sm text-slate-400">
            Already have an account? <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">Log in</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</x-guest-layout>











