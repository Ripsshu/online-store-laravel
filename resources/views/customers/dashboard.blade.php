<x-app-layout>
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Available Products</h2>

        <p class="mb-4"><strong>Your Credit:</strong> ${{ auth()->user()->credit }}</p>

        @if(session('success'))
            <div class="bg-green-200 p-3 mb-4">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="bg-red-200 p-3 mb-4">{{ session('error') }}</div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($products as $product)
                <div class="border p-4 rounded shadow">
                    <h3 class="text-xl font-bold">{{ $product->name }}</h3>
                    <p>{{ $product->description }}</p>
                    <p><strong>Price:</strong> ${{ $product->price }}</p>
                    <p><strong>Stock:</strong> {{ $product->quantity }}</p>

                    <form action="{{ route('products.buy', $product) }}" method="POST" class="mt-3">
                        @csrf
                        <input type="number" name="quantity" min="1" max="{{ $product->quantity }}" value="1" class="border p-2 w-full mb-2">
                        <button class="bg-green-500 text-white px-4 py-2 rounded w-full">Buy</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>