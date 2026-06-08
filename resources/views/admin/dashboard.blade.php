<x-admin-layout>

    <x-slot name="title">
        Admin Dashboard
    </x-slot>

    <div class="space-y-6">

        <!-- Welcome -->
        <div class="bg-white rounded-2xl shadow p-6">

            <h2 class="text-3xl font-bold text-gray-800">
                Welcome Admin 👋
            </h2>

            <p class="text-gray-500 mt-2">
                Manage the entire library system from one place.
            </p>

        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Total Books -->
            <div class="bg-white rounded-2xl shadow p-6">

                <h3 class="text-gray-500 text-sm">
                    Total Books
                </h3>

                <p class="text-4xl font-bold text-indigo-600 mt-2">
                    {{ $totalBooks }}
                </p>

            </div>

            <!-- Students -->
            <div class="bg-white rounded-2xl shadow p-6">

                <h3 class="text-gray-500 text-sm">
                    Students
                </h3>

                <p class="text-4xl font-bold text-green-600 mt-2">
                    {{ $totalStudents }}
                </p>

            </div>

            <!-- Borrow Requests -->
            <div class="bg-white rounded-2xl shadow p-6">

                <h3 class="text-gray-500 text-sm">
                    Pending Requests
                </h3>

                <p class="text-4xl font-bold text-yellow-500 mt-2">
                    {{ $borrowRequests }}
                </p>

            </div>

            <!-- Returned Books -->
            <div class="bg-white rounded-2xl shadow p-6">

                <h3 class="text-gray-500 text-sm">
                    Returned Books
                </h3>

                <p class="text-4xl font-bold text-blue-600 mt-2">
                    {{ $returnedBooks }}
                </p>

            </div>

        </div>

        <!-- Recent Borrowings -->
        <div class="bg-white rounded-2xl shadow p-6">

            <div class="flex justify-between items-center mb-6">

                <h2 class="text-2xl font-bold text-gray-800">
                    Recent Borrow Requests
                </h2>

                <a href="{{ route('admin.borrowings') }}"
                   class="text-indigo-600 hover:text-indigo-800 font-semibold">

                    View All

                </a>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="text-left px-6 py-4">Student</th>
                            <th class="text-left px-6 py-4">Book</th>
                            <th class="text-left px-6 py-4">Date</th>
                            <th class="text-left px-6 py-4">Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recentBorrowings as $borrow)

                            <tr class="border-t hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    {{ $borrow->user->name }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $borrow->book->title }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $borrow->borrow_date }}
                                </td>

                                <td class="px-6 py-4">
                                    <x-status-badge :status="$borrow->status" />
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4"
                                    class="text-center py-10 text-gray-500">

                                    No recent borrow requests.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-admin-layout>