<x-admin-layout>

    <x-slot name="title">
        Manage Books
    </x-slot>

    <div class="bg-white rounded-2xl shadow p-6">

        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-bold text-gray-800">
                Library Books
            </h2>

            <a href="{{ route('admin.books.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl">

                + Add Book

            </a>

        </div>

        @if(session('success'))

            <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-5">
                {{ session('success') }}
            </div>

        @endif

        @if(session('error'))

            <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-5">
                {{ session('error') }}
            </div>

        @endif

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead>

                    <tr class="bg-gray-100 text-left">

                        <th class="p-4">Book ID</th>
                        <th class="p-4">Title</th>
                        <th class="p-4">Author</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Qty</th>
                        <th class="p-4">Available</th>
                        <th class="p-4">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($books as $book)

                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-4">{{ $book->book_id }}</td>
                            <td class="p-4">{{ $book->title }}</td>
                            <td class="p-4">{{ $book->author }}</td>
                            <td class="p-4">{{ $book->category }}</td>
                            <td class="p-4">{{ $book->quantity }}</td>
                            <td class="p-4">{{ $book->available }}</td>

                            <td class="p-4 flex gap-2">

                                <a href="{{ route('admin.books.edit', $book->id) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                                    Edit

                                </a>

                                <form method="POST"
                                      action="{{ route('admin.books.destroy', $book->id) }}">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Delete this book?')"
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="p-6 text-center text-gray-500">
                                No books available.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- ✅ PAGINATION ADDED HERE -->
        <div class="mt-6 flex justify-center">

            {{ $books->links() }}

        </div>

    </div>

</x-admin-layout>