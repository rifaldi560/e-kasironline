<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Products Management') }}
            </h2>
            <a href="{{ route('admin.products.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Add New Product
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-amber-200">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto">
                            <thead class="bg-amber-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-amber-800 font-semibold">Name</th>
                                    <th class="px-4 py-2 text-left text-amber-800 font-semibold">Category</th>
                                    <th class="px-4 py-2 text-left text-amber-800 font-semibold">Selling Price</th>
                                    <th class="px-4 py-2 text-left text-amber-800 font-semibold">Purchase Price</th>
                                    <th class="px-4 py-2 text-left text-amber-800 font-semibold">Stock</th>
                                    <th class="px-4 py-2 text-left text-amber-800 font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-amber-100">
                                @forelse($products as $product)
                                    <tr class="hover:bg-amber-25 transition-colors">
                                        <td class="px-4 py-2">{{ $product->name }}</td>
                                        <td class="px-4 py-2">{{ $product->category->name ?? 'N/A' }}</td>
                                        <td class="px-4 py-2">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                                        <td class="px-4 py-2">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                                        <td class="px-4 py-2">{{ $product->stock }}</td>
                                        <td class="px-4 py-2 space-x-2">
                                            <a href="{{ route('admin.products.show', $product) }}" class="text-amber-600 hover:text-amber-700 font-medium">View</a>
                                            <a href="{{ route('admin.products.edit', $product) }}" class="text-amber-600 hover:text-amber-700 font-medium">Edit</a>
                                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-700 font-medium" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-2 text-center text-amber-600">No products found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
