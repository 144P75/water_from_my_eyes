<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
    <title>Sales</title>
</head>

<body>
    @extends('layouts.stock_layout')

    @section('title', 'Sales')
    @section('content')

        <div class="p-6">

            <!-- SEARCH -->
            <div class="bg-white p-4 rounded-xl shadow mb-6">
                <div class="grid grid-cols-4 gap-4">

                    <input type="text" placeholder="Search" class="col-span-2 border rounded-lg px-4 py-2 w-full">

                    <select name="category_id" class="border rounded-lg px-4 py-2 w-full">
                        <option value="">All Product</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->category_name }}
                            </option>
                        @endforeach

                    </select>

                    <select class="border rounded-lg px-4 py-2 w-full">
                        <option>In Stock</option>
                        <option>Low Stock</option>
                        <option>Out of Stock</option>
                    </select>

                </div>
            </div>

            <!--  MAIN GRID -->
            <div class="grid grid-cols-3 gap-6">

                <!--  LEFT SIDE  -->
                <div class="col-span-2">

                    <h2 class="text-xl font-semibold mb-4">Product List</h2>

                    <div class="bg-white p-4 rounded-xl shadow">
                        <table class="w-full text-left">
                            <thead class="border-b">
                                <tr class="text-gray-500 text-sm">
                                    <th>Product</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th>Price</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b">
                                    <td class="py-3">
                                        <p class="font-medium">Sample Product</p>
                                        <p class="text-sm text-gray-400">Detail</p>
                                    </td>
                                    <td>100</td>
                                    <td>
                                        <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">
                                            In Stock
                                        </span>
                                    </td>
                                    <td>$50</td>
                                    <td>
                                        <button class="bg-blue-600 text-white px-4 py-1 rounded-lg">
                                            ADD
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>

                <!--  RIGHT SIDE  -->
                <div>

                    <div class="bg-white p-6 rounded-xl shadow space-y-4">

                        <h2 class="text-xl font-semibold">Current Order</h2>

                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span>$0.00</span>
                        </div>

                        <div class="flex justify-between font-bold text-lg">
                            <span>Total</span>
                            <span class="text-blue-600">$0.00</span>
                        </div>

                        <button
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl transition duration-200">
                            Complete Sale
                        </button>

                        {{-- Bottom Buttons --}}
                        <div class="flex gap-4 mt-4">
                            <button type="button"
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-2xl shadow-md transition duration-200">
                                Print Receipt
                            </button>

                            <button type="button"
                                class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-3 rounded-2xl shadow-md transition duration-200">
                                Cancel
                            </button>
                        </div>

                    </div>

                </div>

            </div>

        </div>


    @endsection
</body>

</html>
