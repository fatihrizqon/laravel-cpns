<x-auth-layout>

    <div class="bg-white dark:bg-neutral-900 border border-gray-200/80 dark:border-neutral-800 rounded-2xl p-6 sm:p-8 shadow-sm dark:shadow-xl transition-colors">

        {{-- Header --}}
        <div class="mb-6">
            <div class="mb-3.5 inline-flex size-10 items-center justify-center rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400">
                <i data-lucide="key-round" class="size-5"></i>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                {{ __('Reset your password') }}
            </h1>
            <p class="mt-1.5 text-sm text-gray-500 dark:text-neutral-400">
                {{ __('Please enter your new password below.') }}
            </p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            {{-- Password Reset Token --}}
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="space-y-4">

                {{-- Email Address --}}
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-neutral-300 mb-1.5">
                        {{ __('Email Address') }}
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $request->email) }}"
                        required
                        autofocus
                        autocomplete="username"
                        class="w-full px-3.5 py-2.5 bg-white dark:bg-neutral-950 border {{ $errors->has('email') ? 'border-red-500 dark:border-red-500 ring-1 ring-red-500/20' : 'border-gray-300 dark:border-neutral-700' }} rounded-xl text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-neutral-500 focus:border-blue-600 dark:focus:border-blue-500 focus:ring-2 focus:ring-blue-600/20 dark:focus:ring-blue-500/20 outline-none transition"
                    />
                    <span class="invalid-feedback text-xs text-red-500 dark:text-red-400 mt-1.5 block"></span>
                    @error('email')
                    <p class="mt-1.5 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- New Password --}}
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-neutral-300 mb-1.5">
                        {{ __('New Password') }}
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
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
                    @error('password')
                    <p class="mt-1.5 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-neutral-300 mb-1.5">
                        {{ __('Confirm Password') }}
                    </label>
                    <div class="relative">
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="w-full px-3.5 py-2.5 pe-10 bg-white dark:bg-neutral-950 border {{ $errors->has('password_confirmation') ? 'border-red-500 dark:border-red-500 ring-1 ring-red-500/20' : 'border-gray-300 dark:border-neutral-700' }} rounded-xl text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-neutral-500 focus:border-blue-600 dark:focus:border-blue-500 focus:ring-2 focus:ring-blue-600/20 dark:focus:ring-blue-500/20 outline-none transition"
                        />
                        <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)"
                            class="absolute inset-y-0 end-0 flex items-center pe-3.5 text-gray-400 hover:text-gray-600 dark:text-neutral-400 dark:hover:text-neutral-200 transition"
                            aria-label="{{ __('Toggle password visibility') }}">
                            <i data-lucide="eye" class="size-4"></i>
                        </button>
                    </div>
                    <span class="invalid-feedback text-xs text-red-500 dark:text-red-400 mt-1.5 block"></span>
                    @error('password_confirmation')
                    <p class="mt-1.5 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-2.5 px-4 inline-flex justify-center items-center gap-2 text-sm font-semibold rounded-xl bg-blue-600 hover:bg-blue-500 text-white shadow-md shadow-blue-500/20 hover:shadow-blue-500/30 focus:outline-none focus:ring-2 focus:ring-blue-500/50 disabled:opacity-50 transition">
                        <span>{{ __('Reset Password') }}</span>
                        <i data-lucide="arrow-right" class="size-4"></i>
                    </button>
                </div>

            </div>
        </form>

    </div>

    @push('script')
    <script>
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
