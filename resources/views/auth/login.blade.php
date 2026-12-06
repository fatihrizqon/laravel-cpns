<x-auth-layout>

    <div class="bg-white dark:bg-neutral-900 border border-gray-200/80 dark:border-neutral-800 rounded-2xl p-6 sm:p-8 shadow-sm dark:shadow-xl transition-colors">
        
        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                {{ __('Log in to your account') }}
            </h1>
            <p class="mt-1.5 text-sm text-gray-500 dark:text-neutral-400">
                {{ config('app.name') }} — {{ __('Enterprise Dashboard') }}
            </p>
        </div>

        {{-- Form --}}
        <form id="form-element" method="POST" action="{{ route('login') }}" enctype="multipart/form-data">
            @csrf

            <div class="space-y-4">

                {{-- Username / Email --}}
                <div>
                    <label for="login" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-neutral-300 mb-1.5">
                        {{ __('Username or Email') }}
                    </label>
                    <input
                        id="login"
                        type="text"
                        name="login"
                        value="{{ old('login') }}"
                        autofocus
                        autocomplete="username"
                        placeholder="you@company.com"
                        class="w-full px-3.5 py-2.5 bg-white dark:bg-neutral-950 border {{ $errors->has('login') ? 'border-red-500 dark:border-red-500 ring-1 ring-red-500/20' : 'border-gray-300 dark:border-neutral-700' }} rounded-xl text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-neutral-500 focus:border-blue-600 dark:focus:border-blue-500 focus:ring-2 focus:ring-blue-600/20 dark:focus:ring-blue-500/20 outline-none transition"
                    />
                    <span class="invalid-feedback text-xs text-red-500 dark:text-red-400 mt-1.5 block"></span>
                </div>

                {{-- Password --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-neutral-300">
                            {{ __('Password') }}
                        </label>
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-xs text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300 hover:underline transition font-medium">
                            {{ __('Forgot password?') }}
                        </a>
                        @endif
                    </div>
                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full px-3.5 py-2.5 pe-10 bg-white dark:bg-neutral-950 border {{ $errors->has('password') ? 'border-red-500 dark:border-red-500 ring-1 ring-red-500/20' : 'border-gray-300 dark:border-neutral-700' }} rounded-xl text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-neutral-500 focus:border-blue-600 dark:focus:border-blue-500 focus:ring-2 focus:ring-blue-600/20 dark:focus:ring-blue-500/20 outline-none transition"
                        />
                        <button type="button" onclick="togglePasswordVisibility('password', this)"
                            class="absolute inset-y-0 end-0 flex items-center pe-3.5 text-gray-400 hover:text-gray-600 dark:text-neutral-400 dark:hover:text-neutral-200 transition"
                            aria-label="{{ __('Toggle password visibility') }}">
                            <i data-lucide="eye" class="size-4"></i>
                        </button>
                    </div>
                    <span class="invalid-feedback text-xs text-red-500 dark:text-red-400 mt-1.5 block"></span>
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center gap-2 pt-0.5">
                    <input id="remember-me" name="remember" type="checkbox"
                        class="size-4 rounded border-gray-300 dark:border-neutral-700 bg-white dark:bg-neutral-950 text-blue-600 focus:ring-blue-500 focus:ring-offset-0 dark:focus:ring-offset-neutral-900 transition">
                    <label for="remember-me" class="text-xs text-gray-600 dark:text-neutral-400 select-none cursor-pointer">
                        {{ __('Remember me on this device') }}
                    </label>
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-2.5 px-4 inline-flex justify-center items-center gap-2 text-sm font-semibold rounded-xl bg-blue-600 hover:bg-blue-500 text-white shadow-md shadow-blue-500/20 hover:shadow-blue-500/30 focus:outline-none focus:ring-2 focus:ring-blue-500/50 disabled:opacity-50 disabled:pointer-events-none transition">
                        <span>{{ __('Sign In') }}</span>
                        <i data-lucide="arrow-right" class="size-4"></i>
                    </button>
                </div>

            </div>
        </form>

        {{-- Footer --}}
        @if (Route::has('register'))
        <div class="mt-6 pt-5 border-t border-gray-100 dark:border-neutral-800 text-center">
            <p class="text-xs text-gray-500 dark:text-neutral-400">
                {{ __('Do not have an account?') }}
                <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300 hover:underline font-semibold transition ml-1">
                    {{ __('Create an account →') }}
                </a>
            </p>
        </div>
        @endif

    </div>

    @push('script')
    <script type="module">
        $('#form-element').formAjaxSubmit({
            doneCallback: function() {
                window.location.reload();
            }
        });

        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            const icon = btn.querySelector('i');
            if (icon) {
                icon.setAttribute('data-lucide', isHidden ? 'eye-off' : 'eye');
                if (window.lucide) window.lucide.createIcons({ root: btn });
            }
        }
        window.togglePasswordVisibility = togglePasswordVisibility;
    </script>
    @endpush

</x-auth-layout>
