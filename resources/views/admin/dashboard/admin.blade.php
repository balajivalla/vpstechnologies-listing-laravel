<x-admin-layout title="Admin Dashboard">
    <h2 class="text-xl font-semibold">Admin Dashboard</h2>

    <div class="mt-4">
        <p>Welcome, <strong>{{ auth()->user()->name }}</strong> (Admin)</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <div class="mt-3">
                <button type="submit" class="btn btn_primary rounded-3">
                    Logout
                </button>
           </div>
        </form>
    </div>
</x-admin-layout>