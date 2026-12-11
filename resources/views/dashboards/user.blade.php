<!-- resources/views/dashboards/admin.blade.php -->

<x-user-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">User Dashboard</h2>
    </x-slot>

    <div class="mt-4">
        <p>Welcome, <strong>{{ auth()->user()->name }}</strong> (User)</p>

        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <div class="mt-3">
                <button type="submit" class="btn btn_primary rounded-3">
                    Logout
                </button>
           </div>
        </form>
    </div>
</x-user-layout>
