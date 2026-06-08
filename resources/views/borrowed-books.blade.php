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

        <div class="bg-green-100 border border-green-200 text-green-700 p-4 rounded-2xl mb-5">
            {{ session('success') }}
        </div>

    @endif

    <!-- Error Message -->
    @if(session('error'))

        <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-2xl mb-5">
            {{ session('error') }}
        </div>

    @endif

    <!-- Borrowed Books -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 space-y-5">

        @forelse($borrowings as $borrow)

            <div class="border border-gray-100 rounded-2xl p-5
                flex flex-col lg:flex-row lg:items-center
                lg:justify-between gap-5 hover:shadow-md
                transition duration-300">

                <!-- LEFT -->
                <div class="flex items-start gap-4">

                    <!-- Book Icon -->
                    <div class="w-14 h-14 rounded-2xl bg-indigo-100
                        flex items-center justify-center text-2xl">

                        📚

                    </div>

                    <!-- Book Details -->
                    <div>

                        <h3 class="text-lg font-bold text-gray-800">
                            {{ $borrow->book->title ?? 'Deleted Book' }}
                        </h3>

                        <p class="text-gray-500 text-sm mt-1">
                            Author:
                            <span class="font-medium">
                                {{ $borrow->book->author ?? 'N/A' }}
                            </span>
                        </p>

                        <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-500">

                            <p>
                                Borrowed:
                                <span class="font-medium text-gray-700">
                                    {{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d M Y') }}
                                </span>
                            </p>

                            @if($borrow->return_date)

                                <p>
                                    Return Date:
                                    <span class="font-medium text-gray-700">
                                        {{ \Carbon\Carbon::parse($borrow->return_date)->format('d M Y') }}
                                    </span>
                                </p>

                            @endif

                        </div>

                    </div>

                </div>

                <!-- RIGHT -->
                <div class="flex flex-col items-start lg:items-end gap-3">

                    {{-- Borrowed --}}
                    @if($borrow->status == 'approved')

                        <span class="bg-green-100 text-green-700
                            px-4 py-2 rounded-full text-sm font-semibold">

                            Borrowed

                        </span>

                        <!-- Return Request -->
                        <form method="POST"
                              action="{{ route('return.book', $borrow->id) }}">

                            @csrf
                            @method('PUT')

                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700
                                text-white px-5 py-2.5 rounded-xl
                                text-sm font-medium transition duration-300
                                shadow-sm hover:shadow-lg">

                                Request Return

                            </button>

                        </form>

                    {{-- Borrow Pending --}}
                    @elseif($borrow->status == 'pending')

                        <span class="bg-yellow-100 text-yellow-700
                            px-4 py-2 rounded-full text-sm font-semibold">

                            Pending Approval

                        </span>

                    {{-- Return Pending --}}
                    @elseif($borrow->status == 'return_pending')

                        <span class="bg-orange-100 text-orange-700
                            px-4 py-2 rounded-full text-sm font-semibold">

                            Return Pending

                        </span>

                        <p class="text-xs text-gray-500">
                            Waiting for admin approval
                        </p>

                    {{-- Returned --}}
                    @elseif($borrow->status == 'returned')

                        <span class="bg-blue-100 text-blue-700
                            px-4 py-2 rounded-full text-sm font-semibold">

                            Returned

                        </span>

                    {{-- Rejected --}}
                    @elseif($borrow->status == 'rejected')

                        <span class="bg-red-100 text-red-700
                            px-4 py-2 rounded-full text-sm font-semibold">

                            Rejected

                        </span>

                    @endif

                </div>

            </div>

        @empty

            <!-- Empty State -->
            <div class="text-center py-16">

                <div class="text-6xl mb-4">
                    📚
                </div>

                <h3 class="text-xl font-semibold text-gray-700">
                    No Borrowed Books
                </h3>

                <p class="text-gray-500 mt-2">
                    You have not borrowed any books yet.
                </p>

            </div>

        @endforelse

    </div>

</x-student-layout>