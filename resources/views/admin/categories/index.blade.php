<x-admin-layout>
    <h2 class="text-2xl font-bold mb-4">Categories</h2>
    <a href="{{ route('categories.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Add Category</a>

    <ul class="mt-4">
        @if (session('success'))
            <div class="p-3 bg-green-100 text-green-700 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @foreach($categories as $category)
            <li class="border p-2 flex justify-between">
                {{ $category->name }}
                <div>
                    <a href="{{ route('categories.edit', $category) }}" class="text-blue-600">Edit</a>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 ml-2">Delete</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
</x-admin-layout>
