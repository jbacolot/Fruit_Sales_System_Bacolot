<x-app-layout>

<div class="max-w-3xl mx-auto">

    <div class="bg-white shadow-lg rounded-xl p-6">

        <h1 class="text-3xl font-bold text-gray-800 mb-4">
            {{ $fruit->fruit_name }}
        </h1>

        <div class="space-y-3 text-gray-700">

            <p><strong>Category:</strong> {{ $fruit->category }}</p>

            <p><strong>Price per KG:</strong> ₱{{ $fruit->price_per_kg }}</p>

            <p><strong>Stock:</strong> {{ $fruit->stock_quantity }}</p>

            <p><strong>Description:</strong> {{ $fruit->description }}</p>

            <p>
                <strong>Status:</strong>

                @if($fruit->availability)
                    <span class="text-green-600">Available</span>
                @else
                    <span class="text-red-600">Out of Stock</span>
                @endif
            </p>

        </div>

        <div class="mt-6">

            <a href="{{ route('fruits.index') }}"
               class="text-blue-500">
                ← Back to list
            </a>

        </div>

    </div>

</div>

</x-app-layout>