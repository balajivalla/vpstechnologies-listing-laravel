<x-admin-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold">All Appointments</h2>
    </x-slot>

    <div class="p-4 bg-white shadow rounded">

        <table class="table-auto w-full border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2">Vendor</th>
                    <th class="px-4 py-2">Customer</th>
                    <th class="px-4 py-2">Listing</th>
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Time</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach($appointments as $a)
                    <tr>
                        <td class="px-4 py-2">{{ $a->vendor?->name }}</td>
                        <td class="px-4 py-2">{{ $a->customer?->name }}</td>
                        <td class="px-4 py-2">{{ $a->linkable?->custom_service_name }}</td>
                        <td class="px-4 py-2">{{ $a->start_date }}</td>
                        <td class="px-4 py-2">{{ $a->start_time }}–{{ $a->end_time }}</td>
                        <td class="px-4 py-2">{{ ucfirst($a->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $appointments->links() }}
        </div>
    </div>

</x-admin-layout>