<x-staff-layout>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Subcategories</h1>
        <a href="{{ route('subcategories.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Add Subcategories
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border-collapse border border-gray-200">
        <thead>
            <tr class="bg-gray-100">
                <th class="border p-2 text-left">#</th>
                <th class="border p-2 text-left">Category</th>
                <th class="border p-2 text-left">Subcategory</th>
                <th class="border p-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subcategories as $index => $subcategory)
                <tr>
                    <td class="border p-2">{{ $index + 1 }}</td>
                    <td class="border p-2">{{ $subcategory->category->name }}</td>
                    <td class="border p-2">{{ $subcategory->name }}</td>
                    <td class="border p-2">
                        <a href="{{ route('subcategories.edit', $subcategory->id) }}" 
                           class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">
                            Edit
                        </a>
                        <form action="{{ route('subcategories.destroy', $subcategory->id) }}" 
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Are you sure?')" 
                                    class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="border p-2 text-center text-gray-500">No subcategories found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-staff-layout>