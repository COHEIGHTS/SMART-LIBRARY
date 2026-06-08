@if(session('success'))

    <div class="bg-green-100 border border-green-200 text-green-700 p-4 rounded-2xl mb-5">
        {{ session('success') }}
    </div>

@endif

@if(session('error'))

    <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-2xl mb-5">
        {{ session('error') }}
    </div>

@endif
