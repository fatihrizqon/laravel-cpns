<x-auth-layout>

    <div class="bg-white dark:bg-neutral-900 border border-gray-200/80 dark:border-neutral-800 rounded-2xl p-6 sm:p-8 shadow-sm dark:shadow-xl transition-colors">

        {{-- Header --}}
        <div class="mb-6">
            <div class="mb-3.5 inline-flex size-10 items-center justify-center rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400">
                <i data-lucide="mail-check" class="size-5"></i>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                {{ __('Verify your email') }}
            </h1>
            <p class="mt-1.5 text-sm text-gray-500 dark:text-neutral-400 leading-relaxed">
                {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
            </p>
        </div>

        {{-- Session Status --}}
        @if (session('status') == 'verification-link-sent')
        <div class="mb-4 flex items-center gap-2 rounded-xl border border-green-200 dark:border-green-800/60 bg-green-50 dark:bg-green-950/40 px-4 py-3 text-xs sm:text-sm text-green-700 dark:text-green-300">
            <i data-lucide="check-circle" class="size-4 shrink-0"></i>
            <span>{{ __('A new verification link has been sent to the email address you provided during registration.') }}</span>
        </div>
        @endif

        {{-- Actions --}}
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                    class="w-full sm:w-auto py-2.5 px-4 inline-flex justify-center items-center gap-2 text-sm font-semibold rounded-xl bg-blue-600 hover:bg-blue-500 text-white shadow-md shadow-blue-500/20 hover:shadow-blue-500/30 focus:outline-none focus:ring-2 focus:ring-blue-500/50 disabled:opacity-50 transition">
                    <i data-lucide="send" class="size-4"></i>
                    <span>{{ __('Resend Verification Email') }}</span>
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full sm:w-auto py-2.5 px-4 inline-flex justify-center items-center gap-2 text-sm font-medium rounded-xl border border-gray-200 dark:border-neutral-700 text-gray-600 dark:text-neutral-400 bg-white dark:bg-neutral-950 hover:bg-gray-50 dark:hover:bg-neutral-900 transition">
                    <i data-lucide="log-out" class="size-4"></i>
                    <span>{{ __('Log Out') }}</span>
                </button>
            </form>
        </div>

    </div>

</x-auth-layout>
