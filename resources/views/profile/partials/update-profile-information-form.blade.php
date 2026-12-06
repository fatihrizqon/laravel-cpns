<section>
    <header>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">
            {{ __('Username & Email') }}
        </h2>

        <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form id="form-element" method="POST" action="{{ route('profile.update') }}" class="mt-5">
        @csrf
        @method('patch')

        <div class="grid gap-y-4">
            <div>
                <x-input-label for="name">{{ __('Name') }}</x-input-label>
                <x-text-input id="name" name="name" type="text" class="block mt-1 w-full" required autofocus autocomplete="name" />
            </div>

            <div>
                <x-input-label for="email">{{ __('Email') }}</x-input-label>
                <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" required autocomplete="username" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2">
                        <p class="text-sm text-gray-800 dark:text-neutral-300">
                            {{ __('Your email address is unverified.') }}

                            <button form="send-verification" class="text-blue-600 decoration-2 hover:underline focus:outline-none focus:underline font-medium dark:text-blue-500">
                                {{ __('Click here to re-send the verification email.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <div class="mt-2">
                <x-primary-button>{{ __('Save') }}</x-primary-button>
            </div>
        </div>
    </form>
    
    @push('script')
    <script type="module">
        jsonScriptToFormFields('#form-element', @json($user));
        $('#form-element').formAjaxSubmit();
    </script>
    @endpush
</section>
