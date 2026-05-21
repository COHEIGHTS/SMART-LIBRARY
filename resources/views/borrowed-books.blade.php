
<x-student-layout>

    <x-slot name="title">
        Borrowed Books
    </x-slot>

    <!-- Header -->
    <div class="mb-6">

        <h1 class="text-3xl font-bold text-gray-800">
            Borrowed Books
        </h1>

        <p class="text-gray-500 mt-1">
            Books currently borrowed.
        </p>

    </div>

    <!-- Success Message -->
    @if(session('success'))

        <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-5">
            {{ session('success') }}
        </div>

    @endif

    <!-- Error Message -->
    @if(session('error'))

        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-5">
            {{ session('error') }}
        </div>

    @endif

    <!-- Borrowed Books -->
    <div class="bg-white rounded-2xl shadow p-6 space-y-4">

        @forelse($borrowings as $borrow)

            <div class="border rounded-xl p-4 flex flex-col md:flex-row md:justify-between md:items-center gap-4">

                <!-- Book Info -->
                <div>

                    <h3 class="font-bold text-lg text-gray-800">
                        {{ $borrow->book->title }}
                    </h3>

                    <p class="text-gray-500 text-sm mt-1">
                        Author: {{ $borrow->book->author }}
                    </p>

                    <p class="text-gray-500 text-sm">
                        Borrow Date:
                        {{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d M Y') }}
                    </p>

                    @if($borrow->return_date)

                        <p class="text-gray-500 text-sm">
                            Return Date:
                            {{ \Carbon\Carbon::parse($borrow->return_date)->format('d M Y') }}
                        </p>

                    @endif

                </div>

                <!-- Status + Actions -->
                <div class="flex flex-col items-start md:items-end gap-3">

                    @if($borrow->status == 'approved')

                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">
                            Borrowed
                        </span>

                        <!-- Return Book Button -->
                        <form method="POST"
                              action="{{ route('return.book', $borrow->id) }}">

                            @csrf
                            @method('PUT')

                            <button type="submit"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm transition">

                                Return Book

                            </button>

                        </form>

                    @elseif($borrow->status == 'pending')

                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-medium">
                            Pending Approval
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

                </div>

            </div>

        @empty

            <div class="text-center py-10">

                <p class="text-gray-500 text-lg">
                    No borrowed books found.
                </p>

            </div>

        @endforelse

    </div>

</x-student-layout>
```
