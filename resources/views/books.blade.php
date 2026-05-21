<x-student-layout>

    <x-slot name="title">
        Library Books
    </x-slot>

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Library Books
            </h1>

            <p class="text-gray-500 mt-1">
                Browse all available books in the library.
            </p>
        </div>

        <!-- Search -->
        <form method="GET"
              action="{{ route('books') }}"
              class="flex gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search books..."
                class="w-72 rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            >

            <button
                type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-xl transition"
            >
                Search
            </button>

        </form>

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

    <!-- Books Table -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <!-- Table Head -->
                <thead class="bg-gray-50 border-b">

                    <tr>

                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">
                            Book ID
                        </th>

                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">
                            Book Title
                        </th>

                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">
                            Author
                        </th>

                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">
                            Category
                        </th>

                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">
                            Available
                        </th>

                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">
                            Status
                        </th>

                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">
                            Action
                        </th>

                    </tr>

                </thead>

                <!-- Table Body -->
                <tbody class="divide-y divide-gray-100">

                    @forelse($books as $book)

                        <tr class="hover:bg-gray-50 transition">

                            <!-- Book ID -->
                            <td class="px-6 py-4 font-medium text-gray-700">
                                {{ $book->book_id }}
                            </td>

                            <!-- Title -->
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $book->title }}
                            </td>

                            <!-- Author -->
                            <td class="px-6 py-4 text-gray-600">
                                {{ $book->author }}
                            </td>

                            <!-- Category -->
                            <td class="px-6 py-4 text-gray-600">
                                {{ $book->category }}
                            </td>

                            <!-- Available -->
                            <td class="px-6 py-4 text-gray-700 font-medium">
                                {{ $book->available }}
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">

                                @if($book->available > 0)

                                    <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full font-medium">
                                        Available
                                    </span>

                                @else

                                    <span class="bg-red-100 text-red-700 text-xs px-3 py-1 rounded-full font-medium">
                                        Unavailable
                                    </span>

                                @endif

                            </td>

                            <!-- Action -->
                            <td class="px-6 py-4">

                                @if($book->available > 0)

                                    <form method="POST"
                                          action="{{ route('borrow.book', $book->id) }}">

                                        @csrf

                                        <button
                                            type="submit"
                                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm transition"
                                        >
                                            Borrow
                                        </button>

                                    </form>

                                @else

                                    <button
                                        disabled
                                        class="bg-gray-300 text-gray-600 px-4 py-2 rounded-lg text-sm cursor-not-allowed"
                                    >
                                        Unavailable
                                    </button>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="text-center py-10 text-gray-500">

                                No books found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-student-layout>