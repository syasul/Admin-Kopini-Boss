<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/10 text-emerald-600 rounded-2xl border border-emerald-100 dark:border-emerald-800 text-sm font-bold" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="w-full px-6 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-slate-800 dark:text-slate-100 placeholder-slate-400"
                placeholder="admin@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-sm font-bold text-slate-700 dark:text-slate-300">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-bold text-blue-600 hover:text-blue-700" href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full px-6 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-slate-800 dark:text-slate-100">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" class="h-5 w-5 rounded-lg border-none bg-slate-100 dark:bg-slate-800 text-blue-600 focus:ring-blue-500 focus:ring-offset-0 transition-all" name="remember">
            <span class="ms-3 text-sm font-bold text-slate-500">{{ __('Biarkan saya tetap masuk') }}</span>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full py-5 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-[20px] shadow-2xl shadow-blue-500/30 transform active:scale-[0.98] transition-all uppercase tracking-widest">
                {{ __('Masuk Sekarang') }}
            </button>
        </div>
        
        @if (Route::has('register'))
            <p class="text-center text-sm font-bold text-slate-500 dark:text-slate-400 mt-8">
                Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Daftar Gratis</a>
            </p>
        @endif
    </form>
</x-guest-layout>
