<x-student-layout>

    <x-slot name="title">
        Borrow History
    </x-slot>

    <!-- Header -->
    <div class="mb-6">

        <h1 class="text-3xl font-bold text-gray-800">
            Borrow History
        </h1>

        <p class="text-gray-500 mt-1">
            Your borrowing activity history.
        </p>

    </div>

    <!-- History Card -->
    <div class="bg-white rounded-2xl shadow p-6">

        <div class="space-y-5">

            @forelse($history as $record)

                <div class="border-b pb-4 last:border-b-0">

                    <!-- Book Title -->
                    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">

                        <div>

                            <h3 class="font-semibold text-lg text-gray-800">

                                {{ $record->book->title ?? 'Deleted Book' }}

                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Author:
                                {{ $record->book->author ?? 'N/A' }}
                            </p>

                            <p class="text-sm text-gray-500">
                                Category:
                                {{ $record->book->category ?? 'N/A' }}
                            </p>

                        </div>

                        <!-- Status -->
                        <div>

                            @if($record->status == 'approved')

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Approved
                                </span>

                            @elseif($record->status == 'pending')

                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                    Pending
                                </span>

                            @elseif($record->status == 'returned')

                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                                    Returned
                                </span>

                            @elseif($record->status == 'rejected')

                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                    Rejected
                                </span>

                            @endif

                        </div>

                    </div>

                    <!-- Dates -->
                    <div class="mt-3 text-sm text-gray-500 space-y-1">

                        <p>
                            Borrow Date:
                            {{ \Carbon\Carbon::parse($record->borrow_date)->format('d M Y') }}
                        </p>

                        @if($record->return_date)

                            <p>
                                Return Date:
                                {{ \Carbon\Carbon::parse($record->return_date)->format('d M Y') }}
                            </p>

                        @endif

                    </div>

                </div>

            @empty

                <div class="text-center py-10">

                    <p class="text-gray-500 text-lg">
                        No borrowing history found.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</x-student-layout>