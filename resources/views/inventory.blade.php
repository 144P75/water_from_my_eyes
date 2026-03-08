<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
    <title>Inventory</title>

    <script>
        // Auto-submit form when search/filter changes
        let searchTimeout;

        function autoSubmitForm() {
            document.getElementById('searchForm').submit();
        }

        function searchWithDelay() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(autoSubmitForm, 500); // ค้นหาหลังพิมพ์หยุด 500ms
        }
    </script>
</head>

<body>

    @extends('layouts.stock_layout')

    @section('title', 'Inventory')

    @section('content')

    {{-- <div class="min-h-screen bg-gray-50 p-6"> --}}
    <div class="p- max-w-7xl mx-auto">

        @if ($mode == 'list')
        {{-- SEARCH --}}

                <div class="bg-white p-6 rounded-xl shadow mb-6">
                    <form id="searchForm" method="GET" action="{{ route('inventory') }}" class="flex items-center gap-6">

                        <div class="flex-1">
                            <input type="text" name="search" id="productSearch" value="{{ request('search') }}"
                                placeholder="Search name product" class="w-full px-4 py-3 rounded-xl border"
                                oninput="searchWithDelay()">
                        </div>

                        {{-- Category Filter --}}
                        <select name="category_id" id="categoryFilter"
                            class="px-4 py-3 rounded-xl border focus:ring-2 focus:ring-blue-400"
                            onchange="autoSubmitForm()">
                            <option value="">All Product</option>
                            @foreach ($categories as $cat)
                                <option value="{{ strtolower($cat->category_name) }}"
                                    {{ request('category_id') == strtolower($cat->category_name) ? 'selected' : '' }}>
                                    {{ $cat->category_name }}
                                </option>
                            @endforeach
                        </select>

                        {{-- Stock Status Filter --}}
                        <select name="stock_status" class="px-4 py-3 rounded-xl border focus:ring-2 focus:ring-blue-400"
                            onchange="autoSubmitForm()">
                            {{-- <option value="">All Stock Status</option> --}}
                            <option value="" {{ request('stock_status') == '' ? 'selected' : '' }}>All Stock </option>
                            <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>In Stock
                            </option>
                            <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Low
                                Stock</option>
                            <option value="out_stock" {{ request('stock_status') == 'out_stock' ? 'selected' : '' }}>Out of
                                Stock</option>
                        </select>

                        <a href="{{ route('inventory', ['mode' => 'add']) }}"
                            class="bg-blue-600 text-white px-6 py-3 rounded-xl shadow hover:bg-blue-700 transition">
                            + Add New Product
                        </a>

                    </form>
                </div>

        <div class="grid grid-cols-4 gap-6 mb-6">

            <div class="bg-white p-6 rounded-xl shadow">
                <p>Total Items</p>
                <h2>{{ $totalItems }}</h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p>Low Stock</p>
                <h2>{{ $lowStock }}</h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p>Expiring Soon</p>
                <h2>{{ $expiringSoon }}</h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p>Out of stock</p>
                <h2>{{ $outOfStock }}</h2>
            </div>

        </div>
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Product List</h2>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full text-sm">

                        <!-- HEADER -->
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-6 py-4 text-left">Product Info</th>
                                <th class="px-6 py-4 text-left">Barcode</th>
                                <th class="px-6 py-4 text-left">Stock</th>
                                <th class="px-6 py-4 text-left">Category</th>
                                <th class="px-6 py-4 text-left">Status</th>
                                <th class="px-6 py-4 text-left">Price</th>
                                <th class="px-6 py-4 text-left"></th>
                            </tr>
                        </thead>

                <!-- BODY -->
                <tbody class="divide-y divide-gray-100 text-gray-700">

                            @forelse ($products as $product)
                                <tr class="hover:bg-gray-50 transition">

                        <!-- PRODUCT INFO -->
                        <td class="px-6 py-5">
                            <div>
                                <div class="font-medium text-gray-800">
                                    {{ $product->p_name }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    Size: {{ $product->p_size }}
                                </div>
                            </div>
                        </td>

                                    <!-- BARCODE -->
                                    <td class="px-6 py-5 text-gray-800">
                                        {{ $product->barcode ?? '-' }}
                                    </td>

                                    <!-- STOCK -->
                                    <td class="px-6 py-5 font-medium">
                                        {{ $product->stocks->sum('quantity_remaining') }}
                                    </td>

                                    <!-- CATEGORY -->
                                    <td class="px-6 py-5 text-gray-800">
                                        {{ $product->category->category_name ?? '-' }}
                                    </td>

                                    <!-- STATUS BADGE -->
                                    <td class="px-6 py-5">
                                        @php
                                            $stock = $product->stocks->sum('quantity_remaining');
                                        @endphp

                            @if ($stock > 20)
                            <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-600">
                                In Stock
                            </span>
                            @elseif($stock > 0)
                            <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-600">
                                Low Stock
                            </span>
                            @else
                            <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-600">
                                Out of Stock
                            </span>
                            @endif
                        </td>

                                    <!-- PRICE -->
                                    <td class="px-6 py-5 font-medium text-gray-800">
                                        {{ number_format($product->p_price, 2) }}
                                    </td>
                                    <td>
                                        <a href="#"
                                            class="flex items-center gap-3 px-4 py-3 rounded-xl  ">
                                            <span class="material-icons ">more_vert</span>

                                        </a>
                                        {{-- <a href="{{ route('products.show', $product->id) }}" class="text-blue-500 hover:text-blue-700">
                                            View Details more_vert
                                        </a> --}}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-gray-400">
                                        No products found.
                                    </td>
                                </tr>
                            @endforelse

                </tbody>
            </table>
        </div>
    </div>
    @else
    <!-- ADD PRODUCT PAGE -->

    <div class="max-w-4xl mx-auto">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-semibold text-gray-800">Add New Product</h1>
            <p class="text-sm text-gray-500 mt-1">
                Create and manage your store inventory efficiently
            </p>
        </div>

        <!-- Card -->
        <div class="bg-white shadow-sm rounded-2xl p-6 border border-gray-100">

            <form method="POST" action="{{ route('products.store') }}" class="space-y-6">
                @csrf

                <!-- General Information Title -->
                <h2 class="text-sm font-semibold text-gray-400 tracking-wider uppercase">
                    General Information
                </h2>

                <!-- Product Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Product Name
                    </label>
                    <input type="text" name="p_name"
                        class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="e.g. Sparkling Mineral Water 500ml">
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Category
                    </label>
                    <select name="category_id"
                        class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->category_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Divider -->
                <hr>

                <!-- 3 Column Row -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- Product Price -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Product Price
                        </label>
                        <input type="number" step="0.01" name="p_price"
                            class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>

                    <!-- Product Size -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Product Size
                        </label>
                        <input type="number" name="p_size"
                            class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>

                    <!-- Barcode -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Barcode
                        </label>
                        <input type="text" name="barcode"
                            class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>

                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 pt-4">
                    <a href="{{ route('inventory') }}"
                        class="px-6 py-2 text-sm rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 transition">
                        Cancel
                    </a>

                    <button type="submit"
                        class="px-6 py-2 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition shadow-sm">
                        Save Product
                    </button>
                </div>

            </form>

        </div>
    </div>
    {{-- </div> --}}
    @endif
    @endsection

    <script>

let products = [
@foreach($products as $product)
{
name: "{{ strtolower($product->p_name) }}"
},
@endforeach
];

const searchInput = document.getElementById("productSearch");
const resultBox = document.getElementById("searchResult");

if (searchInput) {

    searchInput.addEventListener("keyup", function(){

        let keyword = this.value.toLowerCase();

        resultBox.innerHTML = "";

        if(keyword.length === 0){
            resultBox.classList.add("hidden");
            return;
        }

        let filtered = products.filter(p => p.name.startsWith(keyword));

        filtered.slice(0,5).forEach(p => {

            let item = document.createElement("div");

            item.className = "px-4 py-2 hover:bg-gray-100 cursor-pointer";

            item.innerText = p.name;

            item.onclick = function(){

                searchInput.value = p.name;

                resultBox.classList.add("hidden");

            };

            resultBox.appendChild(item);

        });

        if(filtered.length > 0){
            resultBox.classList.remove("hidden");
        }else{
            resultBox.classList.add("hidden");
        }

    });

}

</script>
</body>

</html>