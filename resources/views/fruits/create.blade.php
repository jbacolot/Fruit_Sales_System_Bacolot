<x-app-layout>

<div class="max-w-3xl mx-auto">

    <div class="mb-6">

        <h1 class="text-3xl font-bold text-gray-800">
            Add Fruit
        </h1>

        <p class="text-gray-500">
            Create a new fruit product
        </p>

    </div>

    <form method="POST"
          action="{{ route('fruits.store') }}"
          class="bg-white shadow-lg rounded-xl p-6">

        @csrf

        <div class="space-y-5">

            <!-- FRUIT NAME -->
            <div>

                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Fruit Name
                </label>

                <input type="text"
                       name="fruit_name"
                       placeholder="Enter fruit name"
                       class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-green-400">

            </div>

            <!-- CATEGORY -->
            <div>

                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Category
                </label>

                <input type="text"
                       name="category"
                       placeholder="e.g. Citrus, Berry"
                       class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-green-400">

            </div>

            <!-- PRICE -->
            <div>

                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Price per KG
                </label>

                <input type="number"
                       step="0.01"
                       name="price_per_kg"
                       placeholder="Enter price per kg"
                       class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-green-400">

            </div>

            <!-- STOCK -->
            <div>

                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Stock Quantity
                </label>

                <input type="number"
                       name="stock_quantity"
                       placeholder="Enter stock quantity"
                       class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-green-400">

            </div>

            <!-- DESCRIPTION -->
            <div>

                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Description
                </label>

                <textarea name="description"
                          rows="5"
                          placeholder="Enter fruit description"
                          class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-green-400"></textarea>

            </div>

            <!-- AVAILABILITY -->
            <div>

                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Availability
                </label>

                <select name="availability"
                        class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-green-400">

                    <option value="1">Available</option>
                    <option value="0">Out of Stock</option>

                </select>

            </div>

        </div>

        <!-- BUTTON -->
        <div class="mt-8 flex justify-end">

            <button type="submit"
                    class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-xl shadow-lg">
                Save Fruit
            </button>

        </div>

    </form>

</div>

</x-app-layout>