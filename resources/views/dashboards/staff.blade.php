<x-staff-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Staff Dashboard</h2>
    </x-slot>

    <p>Welcome to the Staff Dashboard!</p>
    <!-- Logout Button -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <div class="mt-3">
            <button type="submit" class="btn btn_primary rounded-3">
                Logout
            </button>
        </div>
    </form>
</x-staff-layout>