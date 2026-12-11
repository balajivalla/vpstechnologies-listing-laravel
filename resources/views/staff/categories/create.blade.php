<x-staff-layout>
    <h2 class="text-2xl font-bold mb-4">Add Category</h2>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <input type="text" name="name" class="border p-2 w-full mb-4" placeholder="Category Name" required>
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Save</button>
    </form>
</x-staff-layout>