<x-student-layout>

    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Profile Settings
        </h1>

        <p class="text-gray-500 mt-1">
            Manage your account information and security settings.
        </p>
    </div>

    <div class="space-y-6">

        <!-- Update Profile -->
        <div class="bg-white rounded-2xl shadow p-6">

            <div class="mb-4">
                <h2 class="text-xl font-bold text-gray-800">
                    Update Profile Information
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Update your account's profile information and email address.
                </p>
            </div>

            <div class="max-w-2xl">
                @include('profile.partials.update-profile-information-form')
            </div>

        </div>

        <!-- Update Password -->
        <div class="bg-white rounded-2xl shadow p-6">

            <div class="mb-4">
                <h2 class="text-xl font-bold text-gray-800">
                    Change Password
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Ensure your account is using a strong password.
                </p>
            </div>

            <div class="max-w-2xl">
                @include('profile.partials.update-password-form')
            </div>

        </div>

        <!-- Delete Account -->
        <div class="bg-white rounded-2xl shadow p-6 border border-red-100">

            <div class="mb-4">
                <h2 class="text-xl font-bold text-red-600">
                    Delete Account
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Permanently delete your account and all related data.
                </p>
            </div>

            <div class="max-w-2xl">
                @include('profile.partials.delete-user-form')
            </div>

        </div>

    </div>

</x-student-layout>