<x-admin-layout>

    <x-slot name="title">
        Edit Book
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">

        @if(session('success'))
            <div class="mb-5 bg-green-100 text-green-700 px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 bg-red-100 text-red-700 px-4 py-3 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 bg-red-100 text-red-700 px-4 py-3 rounded-xl">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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