<x-app-layout>

<div class="max-w-3xl mx-auto">

    <div class="mb-6">

        <h1 class="text-3xl font-bold text-gray-800">
            Edit Fruit
        </h1>

        <p class="text-gray-500">
            Update fruit information
        </p>

    </div>

    <form method="POST"
          action="{{ route('fruits.update', $fruit->id) }}"
          class="bg-white shadow-lg rounded-xl p-6">

        @csrf
        @method('PUT')

        <div class="space-y-5">

            <input type="text"
                   name="fruit_name"
                   value="{{ $fruit->fruit_name }}"
                   class="w-full border rounded-xl p-3"
                   placeholder="Fruit name">

            <input type="text"
                   name="category"
                   value="{{ $fruit->category }}"
                   class="w-full border rounded-xl p-3"
                   placeholder="Category">

            <input type="number"
                   name="price_per_kg"
                   value="{{ $fruit->price_per_kg }}"
                   class="w-full border rounded-xl p-3"
                   placeholder="Price per kg">

            <input type="number"
                   name="stock_quantity"
                   value="{{ $fruit->stock_quantity }}"
                   class="w-full border rounded-xl p-3"
                   placeholder="Stock">

            <textarea name="description"
                      class="w-full border rounded-xl p-3"
                      rows="5">{{ $fruit->description }}</textarea>

            <select name="availability"
                    class="w-full border rounded-xl p-3">

                <option value="1" {{ $fruit->availability ? 'selected' : '' }}>Available</option>
                <option value="0" {{ !$fruit->availability ? 'selected' : '' }}>Out of Stock</option>

            </select>

        </div>

        <div class="mt-8 flex justify-end">

            <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-xl">
                Update Fruit
            </button>

        </div>

    </form>

</div>

</x-app-layout>