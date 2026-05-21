<x-admin-layout>

    <x-slot name="title">
        Edit Book
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">

        <form method="POST"
              action="{{ route('admin.books.update', $book->id) }}"
              class="space-y-5">

            @csrf
            @method('PUT')

            <input type="text"
                   name="book_id"
                   value="{{ $book->book_id }}"
                   class="w-full border rounded-xl px-4 py-3">

            <input type="text"
                   name="title"
                   value="{{ $book->title }}"
                   class="w-full border rounded-xl px-4 py-3">

            <input type="text"
                   name="author"
                   value="{{ $book->author }}"
                   class="w-full border rounded-xl px-4 py-3">

            <input type="text"
                   name="category"
                   value="{{ $book->category }}"
                   class="w-full border rounded-xl px-4 py-3">

            <input type="number"
                   name="quantity"
                   value="{{ $book->quantity }}"
                   class="w-full border rounded-xl px-4 py-3">

            <input type="number"
                   name="available"
                   value="{{ $book->available }}"
                   class="w-full border rounded-xl px-4 py-3">

            <textarea name="description"
                      rows="5"
                      class="w-full border rounded-xl px-4 py-3">{{ $book->description }}</textarea>

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-4 rounded-xl">

                Update Book

            </button>

        </form>

    </div>

</x-admin-layout>