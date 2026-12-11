<x-staff-layout>
    <h1 class="text-2xl font-bold mb-6">Add Subcategories</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('subcategories.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-semibold mb-1">Select Category</label>
            <select name="category_id" class="border p-2 rounded w-full" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div id="subcategory-wrapper">
            <label class="block font-semibold mb-1">Subcategories</label>
            <div class="flex gap-2 mb-2">
                <input type="text" name="subcategories[]" placeholder="Subcategory Name" 
                       class="border p-2 rounded w-full" required>
                <button type="button" class="bg-green-600 text-white px-3 rounded" onclick="addSubcategory()">+</button>
            </div>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Save
        </button>
    </form>

    <script>
        function addSubcategory() {
            let wrapper = document.getElementById('subcategory-wrapper');
            let div = document.createElement('div');
            div.classList.add('flex', 'gap-2', 'mb-2');
            div.innerHTML = `
                <input type="text" name="subcategories[]" placeholder="Subcategory Name" class="border p-2 rounded w-full" required>
                <button type="button" class="bg-red-600 text-white px-3 rounded" onclick="this.parentElement.remove()">-</button>
            `;
            wrapper.appendChild(div);
        }
    </script>
</x-staff-layout>