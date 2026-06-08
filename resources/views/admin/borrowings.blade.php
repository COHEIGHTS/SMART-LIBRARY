<x-admin-layout>

    <x-slot name="title">
        Borrowings
    </x-slot>

    <div class="space-y-5">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>

                <h1 class="text-3xl font-bold text-gray-800">
                    Borrow Requests
                </h1>

                <p class="text-gray-500 mt-1">
                    Manage borrowing and return requests
                </p>

            </div>

            <div class="bg-indigo-100 text-indigo-700 px-5 py-3 rounded-2xl font-semibold shadow-sm">

                Total Requests:
                {{ $borrowings->total() }}

            </div>

        </div>

        <!-- Success Message -->
        @if(session('success'))

            <div class="bg-green-100 border border-green-200 text-green-700 px-5 py-4 rounded-2xl">

                {{ session('success') }}

            </div>

        @endif

        <!-- Error Message -->
        @if(session('error'))

            <div class="bg-red-100 border border-red-200 text-red-700 px-5 py-4 rounded-2xl">

                {{ session('error') }}

            </div>

        @endif

        <!-- Table -->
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
                                Borrow Date
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Due Date
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Return Date
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Late Days
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Penalty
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

                            @php

                                $lateDays = 0;

                                $penalty = 0;

                                if (
                                    in_array($borrow->status, ['approved', 'return_pending'])
                                    && $borrow->due_date
                                ) {

                                    $dueDate = \Carbon\Carbon::parse($borrow->due_date);

                                    if (now()->greaterThan($dueDate)) {

                                        $lateDays = (int) $dueDate->diffInDays(now());

                                        $penalty = $lateDays * 150;

                                    }

                                }

                            @endphp

                            <tr class="border-t hover:bg-gray-50 transition">

                                <!-- Student -->
                                <td class="px-6 py-5">

                                    <div class="font-semibold text-gray-800">
                                        {{ $borrow->user->name ?? 'Deleted User' }}
                                    </div>

                                    <div class="text-sm text-gray-500 mt-1">
                                        {{ $borrow->user->email ?? 'N/A' }}
                                    </div>

                                </td>

                                <!-- Book -->
                                <td class="px-6 py-5">

                                    <div class="font-semibold text-gray-700">
                                        {{ $borrow->book->title ?? 'Deleted Book' }}
                                    </div>

                                    <div class="text-sm text-gray-500 mt-1">
                                        {{ $borrow->book->author ?? 'N/A' }}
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

                                <!-- Due Date -->
                                <td class="px-6 py-5 text-gray-600">

                                    @if($borrow->due_date)

                                        <div>
                                            {{ \Carbon\Carbon::parse($borrow->due_date)->format('d M Y') }}
                                        </div>

                                    @else

                                        <span class="text-gray-400 italic">
                                            Not Set
                                        </span>

                                    @endif

                                </td>

                                <!-- Return Date -->
                                <td class="px-6 py-5 text-gray-600">

                                    @if($borrow->return_date)

                                        <div>
                                            {{ \Carbon\Carbon::parse($borrow->return_date)->format('d M Y') }}
                                        </div>

                                        <div class="text-sm text-gray-400 mt-1">
                                            {{ \Carbon\Carbon::parse($borrow->return_date)->format('h:i A') }}
                                        </div>

                                    @else

                                        <span class="text-gray-400 italic">
                                            Not Returned
                                        </span>

                                    @endif

                                </td>

                                <!-- Late Days -->
                                <td class="px-6 py-5">

                                    @if($lateDays > 0)

                                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-xl font-semibold">

                                            {{ $lateDays }} Day(s)

                                        </span>

                                    @else

                                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-xl font-semibold">

                                            None

                                        </span>

                                    @endif

                                </td>

                                <!-- Penalty -->
                                <td class="px-6 py-5">

                                    @if($penalty > 0)

                                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-xl font-semibold">

                                            KSh {{ number_format($penalty) }}

                                        </span>

                                    @else

                                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-xl font-semibold">

                                            KSh 0

                                        </span>

                                    @endif

                                </td>

                                <!-- Status -->
                                <td class="px-6 py-5">

                                    @if($borrow->status == 'pending')

                                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-medium">

                                            Pending

                                        </span>

                                    @elseif($borrow->status == 'approved')

                                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">

                                            Borrowed

                                        </span>

                                    @elseif($borrow->status == 'return_pending')

                                        <span class="bg-orange-100 text-orange-700 px-4 py-2 rounded-full text-sm font-medium">

                                            Return Pending

                                        </span>

                                    @elseif($borrow->status == 'returned')

                                        <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-medium">

                                            Returned

                                        </span>

                                    @elseif($borrow->status == 'rejected')

                                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-medium">

                                            Rejected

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

                                    @elseif($borrow->status == 'return_pending')

                                        <div class="flex flex-wrap gap-3">

                                            <!-- Approve Return -->
                                            <form method="POST"
                                                  action="{{ route('admin.return.approve', $borrow->id) }}">

                                                @csrf
                                                @method('PUT')

                                                <button type="submit"
                                                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl shadow transition">

                                                    Approve Return

                                                </button>

                                            </form>

                                            <!-- Reject Return -->
                                            <form method="POST"
                                                  action="{{ route('admin.return.reject', $borrow->id) }}">

                                                @csrf
                                                @method('PUT')

                                                <button type="submit"
                                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl shadow transition">

                                                    Reject Return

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

                                <td colspan="9"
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