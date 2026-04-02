<x-app-layout>
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Manage Products</h2>

        @if(session('success'))
            <div class="bg-green-200 p-3 mb-4">{{ session('success') }}</div>
        @endif

        <a href="{{ route('products.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Add Product</a>

        <table class="table-auto w-full mt-4 border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2">Name</th>
                    <th class="p-2">Price</th>
                    <th class="p-2">Quantity</th>
                    <th class="p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td class="p-2">{{ $product->name }}</td>
                        <td class="p-2">${{ $product->price }}</td>
                        <td class="p-2">{{ $product->quantity }}</td>
                        <td class="p-2">
                            <a href="{{ route('products.edit', $product) }}" class="text-blue-600">Edit</a>

                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 ml-2">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>