<x-dashboard-layout>
    <!-- Header Page -->
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">
            {{ __('Profile') }}
        </h2>
        <p class="text-sm text-gray-500 dark:text-neutral-400">Manage your account settings and password.</p>
    </div>

    <div class="space-y-6">
        <div class="p-4 sm:p-8 bg-white border border-gray-200 rounded-xl dark:bg-[#1a1a1a] dark:border-neutral-800">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-4 sm:p-8 bg-white border border-gray-200 rounded-xl dark:bg-[#1a1a1a] dark:border-neutral-800">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- <div class="p-4 sm:p-8 bg-white border border-gray-200 rounded-xl dark:bg-[#1a1a1a] dark:border-neutral-800">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div> --}}
    </div>
</x-dashboard-layout>
