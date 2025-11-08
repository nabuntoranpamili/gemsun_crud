<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
            {{ __('Product Management Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-6 shadow-lg sm:rounded-xl space-y-8">

                {{-- ✅ SUCCESS MESSAGE --}}
                @if(session('success'))
                    <div class="text-green-500 font-semibold mb-3">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- 🟩 ADD PRODUCT FORM --}}
                <div>
                    <h3 class="text-lg font-semibold mb-2 text-gray-800 dark:text-gray-200 flex items-center gap-1">
                        ➕ Add New Product
                    </h3>

                    <form action="{{ route('products.store') }}" method="POST" class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg shadow-sm">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input type="text" name="name" placeholder="Product name" class="border border-gray-300 dark:border-gray-600 dark:bg-gray-800 rounded px-3 py-2 text-gray-800 dark:text-gray-100" required>
                            <input type="number" name="price" placeholder="Price" class="border border-gray-300 dark:border-gray-600 dark:bg-gray-800 rounded px-3 py-2 text-gray-800 dark:text-gray-100" required>
                            <input type="text" name="description" placeholder="Description (optional)" class="border border-gray-300 dark:border-gray-600 dark:bg-gray-800 rounded px-3 py-2 text-gray-800 dark:text-gray-100">
                        </div>
                        <button type="submit" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                            Add Product
                        </button>
                    </form>
                </div>

                {{-- 🧾 PRODUCT TABLE --}}
                <div>
                    <h3 class="text-lg font-semibold mb-2 text-gray-800 dark:text-gray-200 flex items-center gap-1">
                        📦 Product List
                    </h3>

                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-100">
                            <tr>
                                <th class="py-3 px-4">Name</th>
                                <th class="py-3 px-4">Price</th>
                                <th class="py-3 px-4">Description</th>
                                <th class="py-3 px-4 text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($products as $product)
                                <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                    <td class="py-3 px-4">{{ $product->name }}</td>
                                    <td class="py-3 px-4">₱{{ number_format($product->price, 2) }}</td>
                                    <td class="py-3 px-4">{{ $product->description }}</td>

                                    {{-- ✅ ACTIONS --}}
                                    <td class="py-3 px-4 text-center">
                                        <div class="flex flex-col md:flex-row items-center justify-center gap-2">

                                            {{-- UPDATE FORM --}}
                                            <form action="{{ route('products.update', $product->id) }}" method="POST" class="flex flex-wrap gap-2 items-center justify-center bg-gray-50 dark:bg-gray-700 p-2 rounded-lg shadow-sm">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="name" value="{{ $product->name }}" class="border border-gray-300 dark:border-gray-600 dark:bg-gray-800 rounded-lg px-2 py-1 w-24 text-sm text-gray-800 dark:text-gray-100">
                                                <input type="number" name="price" value="{{ $product->price }}" class="border border-gray-300 dark:border-gray-600 dark:bg-gray-800 rounded-lg px-2 py-1 w-20 text-sm text-gray-800 dark:text-gray-100">
                                                <input type="text" name="description" value="{{ $product->description }}" class="border border-gray-300 dark:border-gray-600 dark:bg-gray-800 rounded-lg px-2 py-1 w-32 text-sm text-gray-800 dark:text-gray-100">
                                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-1 rounded-md text-sm shadow">
                                                    Update
                                                </button>
                                            </form>

                                            {{-- DELETE FORM --}}
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button onclick="return confirm('Are you sure you want to delete this product?')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded-md text-sm shadow">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-gray-500 dark:text-gray-400 py-4">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
