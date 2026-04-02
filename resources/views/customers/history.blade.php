<x-app-layout>
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Purchase History</h2>

        <table class="table-auto w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2">Product</th>
                    <th class="p-2">Quantity</th>
                    <th class="p-2">Total</th>
                    <th class="p-2">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchases as $purchase)
                    <tr>
                        <td class="p-2">{{ $purchase->product->name }}</td>
                        <td class="p-2">{{ $purchase->quantity }}</td>
                        <td class="p-2">${{ $purchase->total_price }}</td>
                        <td class="p-2">{{ $purchase->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>