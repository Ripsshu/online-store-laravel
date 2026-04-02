<x-app-layout>
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Edit Product</h2>

        <form method="POST" action="{{ route('products.update', $product) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label>Name</label>
                <input type="text" name="name" value="{{ $product->name }}" class="border w-full p-2">
            </div>

            <div class="mb-4">
                <label>Description</label>
                <textarea name="description" class="border w-full p-2">{{ $product->description }}</textarea>
            </div>

            <div class="mb-4">
                <label>Price</label>
                <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="border w-full p-2">
            </div>

            <div class="mb-4">
                <label>Quantity</label>
                <input type="number" name="quantity" value="{{ $product->quantity }}" class="border w-full p-2">
            </div>

            <button class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</x-app-layout>