<x-guest-layout>
    <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-8 space-y-3">
            <div class="flex items-center gap-3 lg:hidden">
                <a href="/" class="inline-flex items-center gap-3">
                    <x-application-logo class="w-10 h-10 fill-current text-sky-700" />
                    <div>
                        <p class="text-xs uppercase tracking-[0.28em] text-sky-700">Travel Agency</p>
                        <p class="text-lg font-semibold text-slate-900">Operations Portal</p>
                    </div>
                </a>
            </div>
            <div>
                <h2 class="text-3xl font-semibold text-slate-900">Log in</h2>
                <p class="mt-2 text-sm text-slate-600">Use your account to access the dashboard for your role.</p>
            </div>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email Address')" />
                <x-text-input id="email" class="mt-2 block w-full rounded-lg border-slate-300 focus:border-sky-500 focus:ring-sky-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <div class="flex items-center justify-between gap-3">
                    <x-input-label for="password" :value="__('Password')" />
                    @if (Route::has('password.request'))
                        <a class="text-sm font-medium text-sky-700 hover:text-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 rounded-md" href="{{ route('password.request') }}">
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>

                <x-text-input id="password" class="mt-2 block w-full rounded-lg border-slate-300 focus:border-sky-500 focus:ring-sky-500"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <label for="remember_me" class="flex items-center gap-3 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-sky-700 shadow-sm focus:ring-sky-500" name="remember">
                <span>{{ __('Keep me signed in') }}</span>
            </label>

            <div class="space-y-4 pt-2">
                <x-primary-button class="w-full justify-center rounded-lg bg-sky-700 px-4 py-3 text-sm font-semibold hover:bg-sky-800 focus:bg-sky-800 active:bg-sky-900">
                    {{ __('Log in') }}
                </x-primary-button>

                @if (Route::has('register'))
                    <p class="text-center text-sm text-slate-600">
                        Need an account?
                        <a href="{{ route('register') }}" class="font-medium text-sky-700 hover:text-sky-800">Create one</a>
                    </p>
                @endif
            </div>
        </form>
    </div>
</x-guest-layout>
