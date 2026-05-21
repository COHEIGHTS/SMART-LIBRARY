<x-student-layout>

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Settings
        </h1>

        <p class="text-gray-500 mt-1">
            Manage your account settings.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow p-6">

        <div class="space-y-4">

            <div>
                <label class="block text-sm font-medium text-gray-700">
                    Full Name
                </label>

                <input
                    type="text"
                    value="{{ auth()->user()->name }}"
                    class="mt-1 w-full border-gray-300 rounded-lg shadow-sm"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">
                    Email
                </label>

                <input
                    type="email"
                    value="{{ auth()->user()->email }}"
                    class="mt-1 w-full border-gray-300 rounded-lg shadow-sm"
                >
            </div>

            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg">
                Save Changes
            </button>

        </div>

    </div>

</x-student-layout>