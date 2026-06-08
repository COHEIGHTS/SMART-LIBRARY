<x-student-layout>

    <x-slot name="title">
        Student Dashboard
    </x-slot>

    <div class="space-y-6">

        <!-- Welcome -->
        <div class="bg-white rounded-2xl shadow p-6">

            <h2 class="text-3xl font-bold text-gray-800">
                Welcome back, {{ auth()->user()->name }} 👋
            </h2>

            <p class="text-gray-500 mt-2">
                Manage your books and borrowing activities easily.
            </p>

        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Borrowed Books -->
            <div class="bg-white rounded-2xl shadow p-6">

                <h3 class="text-gray-500 text-sm">
                    Borrowed Books
                </h3>

                <p class="text-4xl font-bold text-indigo-600 mt-2">
                    {{ $borrowedBooks }}
                </p>

            </div>

            <!-- Returned Books -->
            <div class="bg-white rounded-2xl shadow p-6">

                <h3 class="text-gray-500 text-sm">
                    Returned Books
                </h3>

                <p class="text-4xl font-bold text-green-600 mt-2">
                    {{ $returnedBooks }}
                </p>

            </div>

            <!-- Pending Requests -->
            <div class="bg-white rounded-2xl shadow p-6">

                <h3 class="text-gray-500 text-sm">
                    Pending Requests
                </h3>

                <p class="text-4xl font-bold text-yellow-500 mt-2">
                    {{ $pendingRequests }}
                </p>

            </div>

            <!-- Available Books -->
            <div class="bg-white rounded-2xl shadow p-6">

                <h3 class="text-gray-500 text-sm">
                    Available Books
                </h3>

                <p class="text-4xl font-bold text-blue-600 mt-2">
                    {{ $availableBooks }}
                </p>

            </div>

        </div>

        <!-- Recent Borrow Requests -->
        <div class="bg-white rounded-2xl shadow p-6">

            <div class="flex justify-between items-center mb-6">

                <h2 class="text-2xl font-bold text-gray-800">
                    Recent Borrow Requests
                </h2>

                <a href="{{ route('books') }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-xl">

                    Browse Books

                </a>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="text-left px-6 py-4">
                                Book
                            </th>

                            <th class="text-left px-6 py-4">
                                Borrow Date
                            </th>

                            <th class="text-left px-6 py-4">
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recentBorrowings as $borrow)

                            <tr class="border-t hover:bg-gray-50">

                                <!-- Book -->
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $borrow->book->title ?? 'Deleted Book' }}
                                </td>

                                <!-- Date -->
                                <td class="px-6 py-4 text-gray-600">
                                    {{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d M Y') }}
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4">

                                    @if($borrow->status == 'pending')

                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                            Pending
                                        </span>

                                    @elseif($borrow->status == 'approved')

                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                            Approved
                                        </span>

                                    @elseif($borrow->status == 'rejected')

                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                            Rejected
                                        </span>

                                    @elseif($borrow->status == 'returned')

                                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                                            Returned
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3"
                                    class="text-center py-10 text-gray-500">

                                    No borrowing activity found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-student-layout>