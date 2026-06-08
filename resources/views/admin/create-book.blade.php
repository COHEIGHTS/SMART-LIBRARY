<x-admin-layout>

    <x-slot name="title">
        Add Book
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-5 bg-green-100 text-green-700 px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Message -->
        @if(session('error'))
            <div class="mb-5 bg-red-100 text-red-700 px-4 py-3 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        <!-- Validation Errors -->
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
              action="{{ route('admin.books.store') }}"
              class="space-y-5">

            @csrf

            <!-- Book ID -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Book ID
                </label>

                <input type="text"
                       name="book_id"
                       value="{{ old('book_id') }}"
                       placeholder="Enter Book ID"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
            </div>

            <!-- Book Title -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Book Title
                </label>

                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       placeholder="Enter Book Title"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
            </div>

            <!-- Author -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Author
                </label>

                <input type="text"
                       name="author"
                       value="{{ old('author') }}"
                       placeholder="Enter Author Name"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
            </div>

            <!-- Category -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Category
                </label>

                <input type="text"
                       name="category"
                       value="{{ old('category') }}"
                       placeholder="Enter Category"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
            </div>

            <!-- Quantity -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Quantity
                </label>

                <input type="number"
                       name="quantity"
                       value="{{ old('quantity') }}"
                       placeholder="Enter Quantity"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
            </div>

            <!-- Description -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Description
                </label>

                <textarea name="description"
                          rows="5"
                          placeholder="Enter Book Description"
                          class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                          required>{{ old('description') }}</textarea>
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-4 rounded-xl font-semibold transition">

                Add Book

            </button>

        </form>

    </div>

</x-admin-layout>