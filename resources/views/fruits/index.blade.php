<x-app-layout>

<div class="max-w-6xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">Fruit List</h1>
            <p class="text-gray-500">Manage all fruit products</p>
        </div>

        <a href="{{ route('fruits.create') }}"
           class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-xl shadow">
            + Add Fruit
        </a>

    </div>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4">Name</th>
                    <th class="p-4">Category</th>
                    <th class="p-4">Price/kg</th>
                    <th class="p-4">Stock</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-center">Actions</th>
                </tr>
            </thead>

            <tbody>

                @foreach($fruits as $fruit)
                <tr class="border-b">

                    <td class="p-4">{{ $fruit->fruit_name }}</td>
                    <td class="p-4">{{ $fruit->category }}</td>
                    <td class="p-4">₱{{ $fruit->price_per_kg }}</td>
                    <td class="p-4">{{ $fruit->stock_quantity }}</td>

                    <td class="p-4">
                        @if($fruit->availability)
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Available
                            </span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                Out of Stock
                            </span>
                        @endif
                    </td>

                    <td class="p-4 text-center space-x-2">

                        <a href="{{ route('fruits.show', $fruit->id) }}"
                           class="text-blue-500">View</a>

                        <a href="{{ route('fruits.edit', $fruit->id) }}"
                           class="text-yellow-500">Edit</a>

                        <form action="{{ route('fruits.destroy', $fruit->id) }}"
                              method="POST"
                              class="inline">

                            @csrf
                            @method('DELETE')

                            <button class="text-red-500"
                                    onclick="return confirm('Delete this fruit?')">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>
                @endforeach

            </tbody>

        </table>

    </div>

</div>

</x-app-layout>