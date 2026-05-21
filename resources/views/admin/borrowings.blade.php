<x-admin-layout>

    <x-slot name="title">
        Borrowings
    </x-slot>

    <div class="space-y-6">

        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>

                <h2 class="text-3xl font-bold text-gray-800">
                    Borrow Requests
                </h2>

                <p class="text-gray-500 mt-1">
                    Manage all student borrowing activities
                </p>

            </div>

            <div class="bg-indigo-100 text-indigo-700 px-5 py-3 rounded-2xl font-semibold shadow-sm">

                Total Requests:
                {{ $borrowings->total() }}

            </div>

        </div>

        <!-- Success Message -->
        @if(session('success'))

            <div class="bg-green-100 border border-green-200 text-green-700 px-5 py-4 rounded-2xl shadow-sm">

                {{ session('success') }}

            </div>

        @endif

        <!-- Error Message -->
        @if(session('error'))

            <div class="bg-red-100 border border-red-200 text-red-700 px-5 py-4 rounded-2xl shadow-sm">

                {{ session('error') }}

            </div>

        @endif

        <!-- Borrowings Table -->
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-100">

                        <tr class="text-left text-gray-700">

                            <th class="px-6 py-4 font-semibold">
                                Student
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Book
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Borrow Date & Time
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Status
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($borrowings as $borrow)

                            <tr class="border-t hover:bg-gray-50 transition">

                                <!-- Student -->
                                <td class="px-6 py-5">

                                    <div class="font-semibold text-gray-800">
                                        {{ $borrow->user->name }}
                                    </div>

                                </td>

                                <!-- Book -->
                                <td class="px-6 py-5">

                                    <div class="font-medium text-gray-700">
                                        {{ $borrow->book->title }}
                                    </div>

                                </td>

                                <!-- Borrow Date -->
                                <td class="px-6 py-5 text-gray-600">

                                    <div>
                                        {{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d M Y') }}
                                    </div>

                                    <div class="text-sm text-gray-400 mt-1">
                                        {{ \Carbon\Carbon::parse($borrow->borrow_date)->format('h:i A') }}
                                    </div>

                                </td>

                                <!-- Status -->
                                <td class="px-6 py-5">

                                    @if($borrow->status == 'pending')

                                        <span class="bg-yellow-100 text-yellow-700 px-4 py-1 rounded-full text-sm font-medium">

                                            Pending

                                        </span>

                                    @elseif($borrow->status == 'approved')

                                        <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-medium">

                                            Approved

                                        </span>

                                    @elseif($borrow->status == 'rejected')

                                        <span class="bg-red-100 text-red-700 px-4 py-1 rounded-full text-sm font-medium">

                                            Rejected

                                        </span>

                                    @elseif($borrow->status == 'returned')

                                        <span class="bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-sm font-medium">

                                            Returned

                                        </span>

                                    @endif

                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-5">

                                    @if($borrow->status == 'pending')

                                        <div class="flex flex-wrap gap-3">

                                            <!-- Approve -->
                                            <form method="POST"
                                                  action="{{ route('admin.borrow.approve', $borrow->id) }}">

                                                @csrf
                                                @method('PUT')

                                                <button type="submit"
                                                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl shadow transition">

                                                    Approve

                                                </button>

                                            </form>

                                            <!-- Reject -->
                                            <form method="POST"
                                                  action="{{ route('admin.borrow.reject', $borrow->id) }}">

                                                @csrf
                                                @method('PUT')

                                                <button type="submit"
                                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl shadow transition">

                                                    Reject

                                                </button>

                                            </form>

                                        </div>

                                    @else

                                        <span class="text-gray-400 italic">

                                            No Actions Available

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="text-center py-14 text-gray-500">

                                    No borrow requests found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="px-6 py-5 border-t bg-gray-50">

                {{ $borrowings->links() }}

            </div>

        </div>

    </div>

</x-admin-layout>