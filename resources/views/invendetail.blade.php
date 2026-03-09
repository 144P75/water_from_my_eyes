<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
    <title>Document</title>
</head>

<body>
    @extends('layouts.stock_layout')

    @section('title', 'DETAIL')
    @section('content')
    
    <div class="flex">

    <!-- MAIN CONTENT -->
    <div class="flex-1 p-8 bg-gray-50 min-h-screen">

        <!-- PAGE TITLE -->
        <h2 class="text-lg font-semibold text-gray-700 mb-6">detail</h2>

        <!-- PRODUCT HEADER -->
        <div class="flex justify-between items-start mb-6">

            <div>
                <h1 class="text-xl font-semibold text-gray-800">
                    น้ำแร่ธรรมชาติ 600มล. (แพ็ค 12)
                </h1>
                <p class="text-sm text-gray-500">
                    Natural Mineral Water - 12 Pack
                </p>
            </div>

            <div class="flex gap-3">
                <button class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm hover:bg-blue-700">
                    Edit
                </button>

                <button class="border border-red-300 text-red-500 px-5 py-2 rounded-lg text-sm hover:bg-red-50">
                    Delete
                </button>
            </div>

        </div>


        <!-- PRODUCT INFO -->
        <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">

            <div class="grid grid-cols-6 gap-6 text-sm">

                <div>
                    <p class="text-xs text-gray-400 uppercase">Category</p>
                    <p class="font-semibold text-gray-700">Beverages</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 uppercase">Selling Price</p>
                    <p class="font-semibold text-gray-700">120.00 THB</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 uppercase">Barcode</p>
                    <p class="font-semibold text-gray-700">885012345678</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 uppercase">Product ID</p>
                    <p class="font-semibold text-gray-700">#P-0042</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 uppercase">Stock Quantity</p>
                    <p class="font-semibold text-gray-700">550 Units</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 uppercase">Status</p>

                    <span class="inline-block bg-green-100 text-green-600 text-xs font-semibold px-3 py-1 rounded-full">
                        IN STOCK
                    </span>
                </div>

            </div>

        </div>



        <!-- PURCHASE HISTORY -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

            <!-- HEADER -->
            <div class="flex justify-between items-center px-6 py-4 border-b">

                <h3 class="text-sm font-semibold text-gray-700">
                    Purchase History
                </h3>

                <a href="#" class="text-blue-500 text-sm hover:underline">
                    View All Records
                </a>

            </div>


            <!-- TABLE -->
            <table class="w-full text-sm">

                <thead class="bg-gray-50 text-gray-400 text-xs uppercase">

                    <tr>
                        <th class="px-6 py-3 text-left">Purchase Date</th>
                        <th class="px-6 py-3 text-left">Expiry Date</th>
                        <th class="px-6 py-3 text-left">Unit Cost (Lot)</th>
                        <th class="px-6 py-3 text-left">Quantity</th>
                        <th class="px-6 py-3 text-right">Remaining</th>
                    </tr>

                </thead>

                <tbody class="divide-y">

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">14 Feb 2026</td>
                        <td class="px-6 py-4">14 Feb 2027</td>
                        <td class="px-6 py-4">95.00</td>
                        <td class="px-6 py-4">50</td>
                        <td class="px-6 py-4 text-right text-blue-600 font-semibold">50</td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">10 Jan 2026</td>
                        <td class="px-6 py-4">10 Jan 2027</td>
                        <td class="px-6 py-4">92.50</td>
                        <td class="px-6 py-4">200</td>
                        <td class="px-6 py-4 text-right text-blue-600 font-semibold">180</td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">15 Dec 2025</td>
                        <td class="px-6 py-4">15 Dec 2026</td>
                        <td class="px-6 py-4">90.00</td>
                        <td class="px-6 py-4">300</td>
                        <td class="px-6 py-4 text-right text-blue-600 font-semibold">320</td>
                    </tr>

                </tbody>

            </table>


            <!-- SUMMARY -->
            <div class="flex justify-end gap-10 px-6 py-5 bg-gray-50">

                <div class="text-right">
                    <p class="text-xs text-gray-400 uppercase">
                        Total Physical Stock
                    </p>
                    <p class="text-blue-600 font-semibold text-lg">
                        550 Units
                    </p>
                </div>

                <div class="text-right">
                    <p class="text-xs text-gray-400 uppercase">
                        Average Unit Cost
                    </p>
                    <p class="text-gray-700 font-semibold text-lg">
                        91.36 THB
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>
    @endsection
</body>

</html>