<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
    <title>Suppliers Page</title>
</head>

<body>
    @extends('layouts.stock_layout')

    @section('title', 'Suppliers')
    @section('content')
    <div class="p-0">

        <h1 class="text-2xl font-semibold mb-4">Add Bill</h1>

        <div class="bg-white rounded-xl shadow p-6">

            <div class="grid grid-cols-3 gap-6 mb-6">

                <div>
                    <label class="text-sm text-gray-600">Supplier</label>

                    <select class="w-full border rounded-lg p-2 mt-1">
                        <option>Select supplier</option>
                        <option>Global Beverages</option>
                        <option>Oceanic Club</option>
                    </select>

                </div>


                <div>
                    <label class="text-sm text-gray-600">Invoice Number</label>

                    <input type="text"
                        value="INV-2024-001"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>


                <div>
                    <label class="text-sm text-gray-600">Purchase Date</label>

                    <input type="date"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>

            </div>

            ---

            <div class="grid grid-cols-2 gap-6 mb-6">

                <div>
                    <p class="text-sm text-gray-600 mb-2">Payment Method</p>

                    <div class="flex gap-3">

                        <button class="border px-4 py-2 rounded-lg">Cash</button>

                        <button class="border px-4 py-2 rounded-lg">Transfer</button>

                        <button class="border px-4 py-2 rounded-lg border-blue-500 text-blue-600">
                            Credit
                        </button>

                    </div>

                </div>


                <div>
                    <p class="text-sm text-gray-600 mb-2">Status</p>

                    <div class="flex gap-3">

                        <button class="border px-4 py-2 rounded-lg">
                            Paid
                        </button>

                        <button class="border px-4 py-2 rounded-lg border-yellow-500 text-yellow-600">
                            Pending
                        </button>

                    </div>

                </div>

            </div>

            ---

            <div class="flex justify-between items-center mb-3">

                <h2 class="text-sm text-gray-500 font-semibold tracking-wide">
                    PRODUCTS LIST
                </h2>

                <button onclick="openProductModal()"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                    + Add Product
                </button>

            </div>

            ---

            <div class="border rounded-lg overflow-hidden mb-6">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50 text-gray-500">

                        <tr>
                            <th class="p-3 text-left">PRODUCT</th>
                            <th class="p-3 text-center">QTY</th>
                            <th class="p-3 text-center">PRICE</th>
                            <th class="p-3 text-right">TOTAL</th>
                            <th class="p-3"></th>
                        </tr>

                    </thead>


                    <tbody>

                        <tr class="border-t">

                            <td class="p-3">
                                Premium Coffee Beans 1kg
                            </td>

                            <td class="p-3 text-center">
                                <input type="number"
                                    value="10"
                                    class="border rounded w-16 text-center">
                            </td>

                            <td class="p-3 text-center">
                                $25.00
                            </td>

                            <td class="p-3 text-right font-semibold">
                                $250.00
                            </td>

                            <td class="p-3 text-center text-gray-400">
                                ✕
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

            ---

            <div class="grid grid-cols-2 gap-6">

                <div>

                    <label class="text-sm text-gray-600">
                        หมายเหตุ / NOTE
                    </label>

                    <textarea
                        class="w-full border rounded-lg p-3 mt-1"
                        rows="4"
                        placeholder="Add internal notes..."></textarea>

                </div>


                <div class="flex flex-col justify-between">

                    <div class="bg-gray-50 rounded-lg p-4 flex justify-between">

                        <span class="text-gray-500">
                            TOTAL AMOUNT
                        </span>

                        <span class="text-blue-600 text-xl font-semibold">
                            $425.00
                        </span>

                    </div>

                    <div class="mt-4">

                        <button class="w-full bg-blue-600 text-white py-3 rounded-lg mb-3">
                            Save Bill
                        </button>

                        <button class="w-full border py-3 rounded-lg">
                            Cancel
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div id="productModal"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden flex items-center justify-center z-[999]">

        <div class="bg-white w-[700px] rounded-xl shadow-lg">

            <!-- Header -->

            <div class="flex justify-between items-center p-5 border-b">

                <h2 class="text-lg font-semibold">
                    Select Product
                </h2>

                <button onclick="closeProductModal()" class="text-gray-400 text-xl">
                    ✕
                </button>

            </div>

            <!-- Search -->

            <div class="p-5 grid grid-cols-2 gap-4">

                <input type="text"
                    placeholder="Search by product name or barcode..."
                    class="border rounded-lg p-2 w-full">

                <select class="border rounded-lg p-2">
                    <option>All Categories</option>
                    <option>Drink</option>
                    <option>Snack</option>
                </select>

            </div>

            <!-- Product List -->

            <div class="px-5 space-y-3 max-h-[300px] overflow-y-auto">

                <div class="flex justify-between items-center border rounded-lg p-3">

                    <div>
                        <p class="font-medium">Coke Original 500ml.</p>
                        <p class="text-sm text-gray-500">SKU: WH-COF-001</p>
                    </div>

                    <button class="bg-blue-600 text-white px-3 py-1 rounded">
                        + Add
                    </button>

                </div>

                <div class="flex justify-between items-center border rounded-lg p-3">

                    <div>
                        <p class="font-medium">Coke Original 1L</p>
                        <p class="text-sm text-gray-500">SKU: WH-TEA-042</p>
                    </div>

                    <button class="bg-blue-600 text-white px-3 py-1 rounded">
                        + Add
                    </button>

                </div>

                <div class="flex justify-between items-center border rounded-lg p-3">

                    <div>
                        <p class="font-medium">Coke Original 1.25L</p>
                        <p class="text-sm text-gray-500">SKU: WH-COF-088</p>
                    </div>

                    <button class="bg-blue-600 text-white px-3 py-1 rounded">
                        + Add
                    </button>

                </div>

            </div>

            <!-- Footer -->

            <div class="flex justify-end gap-3 p-5 border-t">

                <button onclick="closeProductModal()"
                    class="px-4 py-2 border rounded-lg">
                    Cancel
                </button>

                <button onclick="closeProductModal()"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                    Close
                </button>

            </div>

        </div>

    </div>
    <script>
        function openProductModal() {
            document.getElementById("productModal").classList.remove("hidden")
        }

        function closeProductModal() {
            document.getElementById("productModal").classList.add("hidden")
        }
    </script>

    @endsection
</body>

</html>