<x-admin-layout>

    <x-slot name="title">
        Reports & Analytics
    </x-slot>

    <div class="space-y-8">

        <!-- Header -->
        <div class="flex justify-between items-center">

            <div>
                <h2 class="text-3xl font-bold text-gray-800">
                    Library Reports
                </h2>

                <p class="text-gray-500 mt-1">
                    Real-time library analytics and statistics
                </p>
            </div>

            <!-- Download Report -->
            <a href="{{ route('admin.reports.download') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl shadow">

                Download Report

            </a>

        </div>

        <!-- Analytics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Total Books -->
            <div class="bg-white rounded-2xl shadow p-6">

                <p class="text-gray-500">
                    Total Books
                </p>

                <h2 class="text-5xl font-bold text-indigo-600 mt-3">
                    {{ $totalBooks }}
                </h2>

            </div>

            <!-- Total Students -->
            <div class="bg-white rounded-2xl shadow p-6">

                <p class="text-gray-500">
                    Registered Students
                </p>

                <h2 class="text-5xl font-bold text-green-600 mt-3">
                    {{ $totalStudents }}
                </h2>

            </div>

            <!-- Borrowed Books -->
            <div class="bg-white rounded-2xl shadow p-6">

                <p class="text-gray-500">
                    Approved Borrowings
                </p>

                <h2 class="text-5xl font-bold text-yellow-500 mt-3">
                    {{ $approvedBorrowings }}
                </h2>

            </div>

            <!-- Pending Requests -->
            <div class="bg-white rounded-2xl shadow p-6">

                <p class="text-gray-500">
                    Pending Requests
                </p>

                <h2 class="text-5xl font-bold text-red-500 mt-3">
                    {{ $pendingBorrowings }}
                </h2>

            </div>

        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Borrow Status Chart -->
            <div class="bg-white rounded-2xl shadow p-6">

                <h3 class="text-2xl font-bold text-gray-800 mb-6">
                    Borrowing Status
                </h3>

                <canvas id="borrowChart"></canvas>

            </div>

            <!-- Books Availability -->
            <div class="bg-white rounded-2xl shadow p-6">

                <h3 class="text-2xl font-bold text-gray-800 mb-6">
                    Book Availability
                </h3>

                <canvas id="booksChart"></canvas>

            </div>

        </div>

        <!-- Recent Borrow Requests -->
        <div class="bg-white rounded-2xl shadow p-6">

            <div class="flex justify-between items-center mb-6">

                <h3 class="text-2xl font-bold text-gray-800">
                    Recent Borrow Requests
                </h3>

                <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-xl">
                    {{ $recentBorrowings->count() }} Requests
                </span>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="text-left px-6 py-4">Student</th>
                            <th class="text-left px-6 py-4">Book</th>
                            <th class="text-left px-6 py-4">Date & Time</th>
                            <th class="text-left px-6 py-4">Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recentBorrowings as $borrow)

                            <tr class="border-t hover:bg-gray-50">

                                <!-- Student -->
                                <td class="px-6 py-4 font-medium text-gray-700">
                                    {{ $borrow->user->name }}
                                </td>

                                <!-- Book -->
                                <td class="px-6 py-4 text-gray-700">
                                    {{ $borrow->book->title }}
                                </td>

                                <!-- Date + Timestamp -->
                                <td class="px-6 py-4 text-gray-600">

                                    <div class="flex flex-col">

                                        <span class="font-medium">
                                            {{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d M Y') }}
                                        </span>

                                        <span class="text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($borrow->borrow_date)->format('h:i:s A') }}
                                        </span>

                                    </div>

                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4">

                                    @if($borrow->status == 'approved')

                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                            Approved
                                        </span>

                                    @elseif($borrow->status == 'pending')

                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                            Pending
                                        </span>

                                    @else

                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                            Rejected
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4"
                                    class="text-center py-10 text-gray-500">

                                    No borrowings found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

        // Borrowing Status Chart
        const borrowCtx = document.getElementById('borrowChart');

        new Chart(borrowCtx, {

            type: 'doughnut',

            data: {

                labels: ['Approved', 'Pending', 'Rejected'],

                datasets: [{

                    data: [
                        {{ $approvedBorrowings }},
                        {{ $pendingBorrowings }},
                        {{ $rejectedBorrowings }}
                    ],

                    backgroundColor: [
                        '#10B981',
                        '#F59E0B',
                        '#EF4444'
                    ]

                }]

            }

        });

        // Books Availability Chart
        const booksCtx = document.getElementById('booksChart');

        new Chart(booksCtx, {

            type: 'bar',

            data: {

                labels: ['Available Books', 'Borrowed Books'],

                datasets: [{

                    label: 'Library Books',

                    data: [
                        {{ $availableBooks }},
                        {{ $borrowedBooks }}
                    ],

                    backgroundColor: [
                        '#6366F1',
                        '#EF4444'
                    ]

                }]

            }

        });

    </script>

</x-admin-layout>