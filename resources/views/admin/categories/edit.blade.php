<x-admin-layout>
    <h2 class="text-2xl font-bold mb-4">Edit Category</h2>

    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="name" class="border p-2 w-full mb-4" value="{{ $category->name }}" required>
        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
    </form>
</x-admin-layout>