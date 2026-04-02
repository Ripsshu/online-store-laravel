<x-app-layout>
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Add Product</h2>

        <form method="POST" action="{{ route('products.store') }}">
            @csrf

            <div class="mb-4">
                <label>Name</label>
                <input type="text" name="name" class="border w-full p-2">
            </div>

            <div class="mb-4">
                <label>Description</label>
                <textarea name="description" class="border w-full p-2"></textarea>
            </div>

            <div class="mb-4">
                <label>Price</label>
                <input type="number" step="0.01" name="price" class="border w-full p-2">
            </div>

            <div class="mb-4">
                <label>Quantity</label>
                <input type="number" name="quantity" class="border w-full p-2">
            </div>

            <button class="bg-green-500 text-white px-4 py-2 rounded">Save</button>
        </form>
    </div>
</x-app-layout>