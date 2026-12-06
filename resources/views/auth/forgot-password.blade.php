<x-auth-layout>

    <div class="bg-white dark:bg-neutral-900 border border-gray-200/80 dark:border-neutral-800 rounded-2xl p-6 sm:p-8 shadow-sm dark:shadow-xl transition-colors">

        {{-- Header --}}
        <div class="mb-6">
            <div class="mb-3.5 inline-flex size-10 items-center justify-center rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400">
                <i data-lucide="mail" class="size-5"></i>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                {{ __('Forgot your password?') }}
            </h1>
            <p class="mt-1.5 text-sm text-gray-500 dark:text-neutral-400">
                {{ __('No problem. Enter your email and we will send you a password reset link.') }}
            </p>
        </div>

        {{-- Session Status --}}
        @if (session('status'))
        <div class="mb-4 flex items-center gap-2 rounded-xl border border-green-200 dark:border-green-800/60 bg-green-50 dark:bg-green-950/40 px-4 py-3 text-xs sm:text-sm text-green-700 dark:text-green-300">
            <i data-lucide="check-circle" class="size-4 shrink-0"></i>
            <span>{{ session('status') }}</span>
        </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="space-y-4">

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-neutral-300 mb-1.5">
                        {{ __('Email Address') }}
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        autofocus
                        required
                        placeholder="you@company.com"
                        class="w-full px-3.5 py-2.5 bg-white dark:bg-neutral-950 border {{ $errors->has('email') ? 'border-red-500 dark:border-red-500 ring-1 ring-red-500/20' : 'border-gray-300 dark:border-neutral-700' }} rounded-xl text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-neutral-500 focus:border-blue-600 dark:focus:border-blue-500 focus:ring-2 focus:ring-blue-600/20 dark:focus:ring-blue-500/20 outline-none transition"
                    />
                    <span class="invalid-feedback text-xs text-red-500 dark:text-red-400 mt-1.5 block"></span>
                    @error('email')
                    <p class="mt-1.5 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-2.5 px-4 inline-flex justify-center items-center gap-2 text-sm font-semibold rounded-xl bg-blue-600 hover:bg-blue-500 text-white shadow-md shadow-blue-500/20 hover:shadow-blue-500/30 focus:outline-none focus:ring-2 focus:ring-blue-500/50 disabled:opacity-50 transition">
                        <span>{{ __('Send Reset Link') }}</span>
                        <i data-lucide="arrow-right" class="size-4"></i>
                    </button>
                </div>

            </div>
        </form>

        {{-- Back to login --}}
        <div class="mt-6 pt-5 border-t border-gray-100 dark:border-neutral-800 text-center">
            <p class="text-xs text-gray-500 dark:text-neutral-400">
                {{ __('Remember your password?') }}
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300 hover:underline font-semibold transition ml-1">
                    {{ __('Back to Sign in →') }}
                </a>
            </p>
        </div>

    </div>

</x-auth-layout>
