<x-app-layout>

<div class="max-w-6xl mx-auto">

    <div class="mb-6">

        <h1 class="text-3xl font-bold text-gray-800">
            Fruit Reports
        </h1>

        <p class="text-gray-500">
            Filter and view fruit inventory reports
        </p>

    </div>

    <!-- FILTER FORM -->
    <form method="GET" class="bg-white p-5 rounded-xl shadow mb-6 flex gap-4">

        <!-- CATEGORY FILTER -->
        <select name="category" class="border rounded-xl p-2 w-1/3">

            <option value="">All Categories</option>

            @foreach($categories as $cat)
                <option value="{{ $cat }}"
                    {{ request('category') == $cat ? 'selected' : '' }}>
                    {{ $cat }}
                </option>
            @endforeach

        </select>

        <!-- AVAILABILITY FILTER -->
        <select name="availability" class="border rounded-xl p-2 w-1/3">

            <option value="">All Status</option>
            <option value="1" {{ request('availability') == '1' ? 'selected' : '' }}>Available</option>
            <option value="0" {{ request('availability') == '0' ? 'selected' : '' }}>Out of Stock</option>

        </select>

        <button class="bg-blue-500 text-white px-5 py-2 rounded-xl">
            Filter
        </button>

        <a href="{{ route('reports.index') }}"
           class="bg-gray-300 px-5 py-2 rounded-xl">
            Reset
        </a>

        <a href="{{ route('reports.pdf') }}"
   class="bg-red-500 text-white px-4 py-2 rounded-xl">
    Download PDF
</a>

    </form>

    <!-- TABLE -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4">Fruit</th>
                    <th class="p-4">Category</th>
                    <th class="p-4">Price</th>
                    <th class="p-4">Stock</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($fruits as $fruit)
                <tr class="border-b">

                    <td class="p-4">{{ $fruit->fruit_name }}</td>
                    <td class="p-4">{{ $fruit->category }}</td>
                    <td class="p-4">₱{{ $fruit->price_per_kg }}</td>
                    <td class="p-4">{{ $fruit->stock_quantity }}</td>

                    <td class="p-4">
                        @if($fruit->availability)
                            <span class="text-green-600 font-semibold">Available</span>
                        @else
                            <span class="text-red-600 font-semibold">Out of Stock</span>
                        @endif
                    </td>

                </tr>
                @empty

                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">
                        No fruits found.
                    </td>
                </tr>

                @endforelse

                

            </tbody>


        </table>

        

    </div>

</div>



</x-app-layout>