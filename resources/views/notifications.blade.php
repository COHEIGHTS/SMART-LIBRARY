<x-student-layout>

    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Notifications
        </h1>

        <p class="text-gray-500 mt-1">
            Stay updated with your latest library activities.
        </p>
    </div>

    <!-- Notifications Container -->
    <div class="bg-white rounded-2xl shadow p-6 space-y-4">

        @forelse($notifications as $notification)

            <div class="flex items-start gap-4 border-b pb-4">

                <!-- Icon -->
                <div class="w-12 h-12 rounded-full flex items-center justify-center text-2xl

                    @if($notification->status === 'approved')
                        bg-green-100
                    @elseif($notification->status === 'pending')
                        bg-yellow-100
                    @elseif($notification->status === 'rejected')
                        bg-red-100
                    @else
                        bg-blue-100
                    @endif
                ">

                    @if($notification->status === 'approved')
                        ✅
                    @elseif($notification->status === 'pending')
                        ⏰
                    @elseif($notification->status === 'rejected')
                        ❌
                    @else
                        📚
                    @endif

                </div>

                <!-- Notification Content -->
                <div class="flex-1">

                    <!-- Approved -->
                    @if($notification->status === 'approved')

                        <h3 class="font-semibold text-gray-800">
                            Book Borrow Request Approved
                        </h3>

                        <p class="text-gray-500 text-sm mt-1">
                            Your request to borrow
                            <strong>"{{ $notification->book->title ?? 'Deleted Book' }}"</strong>
                            has been approved.
                        </p>

                    <!-- Pending -->
                    @elseif($notification->status === 'pending')

                        <h3 class="font-semibold text-gray-800">
                            Borrow Request Pending
                        </h3>

                        <p class="text-gray-500 text-sm mt-1">
                            Your borrow request for
                            <strong>"{{ $notification->book->title ?? 'Deleted Book' }}"</strong>
                            is awaiting admin approval.
                        </p>

                    <!-- Rejected -->
                    @elseif($notification->status === 'rejected')

                        <h3 class="font-semibold text-gray-800">
                            Borrow Request Rejected
                        </h3>

                        <p class="text-gray-500 text-sm mt-1">
                            Your request for
                            <strong>"{{ $notification->book->title ?? 'Deleted Book' }}"</strong>
                            was rejected.
                        </p>

                    <!-- Returned -->
                    @elseif($notification->status === 'returned')

                        <h3 class="font-semibold text-gray-800">
                            Book Returned Successfully
                        </h3>

                        <p class="text-gray-500 text-sm mt-1">
                            You returned
                            <strong>"{{ $notification->book->title ?? 'Deleted Book' }}"</strong>
                            successfully.
                        </p>

                    @endif

                    <!-- Date -->
                    <p class="text-xs text-gray-400 mt-2">
                        {{ $notification->created_at->diffForHumans() }}
                    </p>

                </div>

            </div>

        @empty

            <div class="text-center py-10">

                <div class="text-5xl mb-3">
                    🔔
                </div>

                <h3 class="text-lg font-semibold text-gray-700">
                    No Notifications Yet
                </h3>

                <p class="text-gray-500 mt-1">
                    Your library notifications will appear here.
                </p>

            </div>

        @endforelse

    </div>

</x-student-layout>