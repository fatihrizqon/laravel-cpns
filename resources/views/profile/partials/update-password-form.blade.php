<section>
    <header>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form id="form-password" method="POST" action="{{ route('password.update') }}" class="mt-5">
        @csrf
        @method('put')

        <div class="grid gap-y-4">
            <div>
                <x-input-label for="update_password_current_password">{{ __('Current Password') }}</x-input-label>
                <x-text-input id="update_password_current_password" name="current_password" type="password" class="block mt-1 w-full" autocomplete="current-password" />
            </div>

            <div>
                <x-input-label for="update_password_password">{{ __('New Password') }}</x-input-label>
                <x-text-input id="update_password_password" name="password" type="password" class="block mt-1 w-full" autocomplete="new-password" />
            </div>

            <div>
                <x-input-label for="update_password_password_confirmation">{{ __('Confirm Password') }}</x-input-label>
                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="block mt-1 w-full" autocomplete="new-password" />
            </div>

            <div class="mt-2">
                <x-primary-button>{{ __('Save') }}</x-primary-button>
            </div>
        </div>
    </form>
    
    @push('script')
    <script type="module">
        $('#form-password').formAjaxSubmit({
            doneCallback: function() {
                $('#form-password')[0].reset();
            }
        });
    </script>
    @endpush
</section>
