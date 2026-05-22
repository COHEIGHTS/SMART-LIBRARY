<x-admin-layout>

    <x-slot name="title">
        Registered Students
    </x-slot>

    <div class="space-y-6">

        <!-- Heading -->
        <div class="flex justify-between items-center">

            <h2 class="text-2xl font-bold text-gray-800">
                Registered Students
            </h2>

            <div class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-xl font-semibold">

                Total Students:
                {{ $students->total() }}

            </div>

        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="text-left px-6 py-4">
                            ID
                        </th>

                        <th class="text-left px-6 py-4">
                            Name
                        </th>

                        <th class="text-left px-6 py-4">
                            Email
                        </th>

                        <th class="text-left px-6 py-4">
                            Registered At
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($students as $student)

                        <tr class="border-t hover:bg-gray-50 transition">

                            <td class="px-6 py-4">
                                {{ $student->id }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $student->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $student->email }}
                            </td>

                            <td class="px-6 py-4 text-gray-500">
                                {{ $student->created_at->format('d M Y') }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4"
                                class="text-center py-10 text-gray-500">

                                No registered students found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="mt-4">

            {{ $students->links() }}

        </div>

    </div>

</x-admin-layout>