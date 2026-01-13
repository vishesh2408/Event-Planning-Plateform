<x-guest-layout>
    <div class="flex items-center justify-center">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <h1 class="text-5xl font-bold tracking-wider mb-2">
                    <span class="text-white">EVENT</span><span class="text-pink-500">LY</span>
                </h1>
                <p class="text-slate-400 text-sm">Verify Your Email</p>
            </div>

            <!-- Glass container -->
            <div class="glass-dark p-8 rounded-3xl border border-white/5">
                <div class="mb-6 text-sm text-slate-300">
                    {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="mb-6 font-medium text-sm text-green-400 bg-green-500/10 border border-green-500/20 rounded-2xl px-4 py-3">
                        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                    </div>
                @endif

                <div class="flex flex-col gap-4">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf

                        <x-primary-button class="w-full justify-center px-6 py-4 bg-pink-500 hover:bg-pink-600 text-white font-semibold rounded-2xl shadow-lg shadow-pink-500/30 transition-all duration-200">
                            {{ __('Resend Verification Email') }}
                        </x-primary-button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="w-full px-6 py-3 text-sm text-slate-400 hover:text-white bg-white/5 hover:bg-white/10 rounded-2xl border border-white/10 transition-all duration-200">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
