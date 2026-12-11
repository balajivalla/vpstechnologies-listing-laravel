<x-staff-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">All Staff Appointments</h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-4">
                <table class="w-full border-collapse border border-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-4 py-2">Vendor</th>
                            <th class="border px-4 py-2">Customer</th>
                            <th class="border px-4 py-2">Date</th>
                            <th class="border px-4 py-2">Time</th>
                            <th class="border px-4 py-2">Status</th>
                            <th class="border px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($appointments as $appointment)
                            <tr>
                                <td class="border px-4 py-2">{{ $appointment->invitee?->name }}</td>
                                <td class="border px-4 py-2">{{ $appointment->title ?? 'N/A' }}</td>
                                <td class="border px-4 py-2">{{ $appointment->start_date }}</td>
                                <td class="border px-4 py-2">{{ $appointment->start_time }} - {{ $appointment->end_time }}</td>
                                <td class="border px-4 py-2">{{ ucfirst($appointment->status) }}</td>
                                <td class="border px-4 py-2">
                                    <a href="{{ route('staff.appointments.show', $appointment) }}" 
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $appointments->links() }}
                </div>
            </div>
        </div>
    </div>
</x-staff-layout>