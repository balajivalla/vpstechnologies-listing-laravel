<x-guest-layout>
    <div class="max-w-md mx-auto mt-10 bg-white shadow-lg rounded-lg p-6">
        <h2 class="text-2xl font-semibold mb-4 text-center">Select Your Role</h2>

        <form method="POST" action="{{ route('select.role.store') }}">
            @csrf
            <input type="hidden" name="user_google_id" value="{{ $user->google_id }}">
            <div class="mb-4">
                <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Choose Role:</label>
                <select name="role" id="role" class="border w-full p-2 rounded" required>
                    <option value="">-- Select Role --</option>
                    <option value="user">User</option>
                    <option value="vendor">Business</option>
                </select>
                @error('role')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded w-full">Continue</button>
        </form>
    </div>
</x-guest-layout>