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

    @section('title', 'History')
    @section('content')
    <div class="p-6 bg-gray-100 min-h-screen">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-semibold text-gray-800">
                    Sales History & Analytics
                </h2>
                <p class="text-gray-500 text-sm">
                    Comprehensive view of your wholesale transaction performance.
                </p>
            </div>

            <div class="flex bg-gray-200 rounded-lg p-1 space-x-1">
                <button class="px-4 py-1 bg-blue-600 text-white rounded-md text-sm">
                    Today
                </button>
                <button class="px-4 py-1 text-sm rounded-md">Week</button>
                <button class="px-4 py-1 text-sm rounded-md">Month</button>
                <button class="px-4 py-1 text-sm rounded-md">Year</button>
            </div>
        </div>


        {{-- Cards --}}
        <div class="grid grid-cols-4 gap-5 mb-8">
            <div class="bg-white rounded-xl shadow p-5 border">
                <p class="text-gray-500 text-sm"> Total Sales Value</p>
                <h3 class="text-2xl font-bold mt-2">$124,500.00</h3>
            </div>

            <div class="bg-white rounded-xl shadow p-5 border">
                <p class="text-gray-500 text-sm">Order Count</p>
                <h3 class="text-2xl font-bold mt-2">1,402</h3>
            </div>

            <div class="bg-white rounded-xl shadow p-5 border">
                <p class="text-gray-500 text-sm">Average Order Value</p>
                <h3 class="text-2xl font-bold mt-2">$88.80</h3>
            </div>

            <div class="bg-white rounded-xl shadow p-5 border">
                <p class="text-gray-500 text-sm">Active Accounts</p>
                <h3 class="text-2xl font-bold mt-2">48</h3>
            </div>
        </div>


        {{-- Table Section --}}
        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            {{-- Top Bar --}}
            <div class="flex justify-between items-center p-5 border-b bg-gray-50">

                <div class="flex items-center bg-gray-100 rounded-lg px-4 py-2 w-1/3">
                    <input type="text"
                        placeholder="Search Order ID, Customer, or Staff..."
                        class="bg-transparent border-none outline-none focus:ring-0 text-sm w-full">
                </div>

                <div class="flex items-center space-x-6 text-sm text-gray-500">
                    <button class="hover:text-blue-600">Filters</button>
                </div>
            </div>


            {{-- Table --}}
            <table class="w-full text-sm">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-left">Order ID</th>
                        <th class="px-6 py-4 text-left">Date & Time</th>
                        <th class="px-6 py-4 text-left">Customer Name</th>
                        <th class="px-6 py-4 text-left">Assigned Staff</th>
                        <th class="px-6 py-4 text-left">Amount</th>
                        <th class="px-6 py-4 text-left">Payment Method</th>
                        <th class="px-6 py-4 text-left">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)
                    <tr class="border-b">

                        <td class="px-6 py-4">{{ $order->id }}</td>

                        <td class="px-6 py-4">{{ $order->o_date }}</td>

                        <td class="px-6 py-4">{{ $order->c_name ?? '-' }}</td>

                        <td class="px-6 py-4">{{ $order->user_id }}</td>

                        <td class="px-6 py-4 font-semibold">
                            ${{ number_format($order->total_amount,2) }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $order->method ?? 'N/A' }}
                        </td>

                        <td class="px-6 py-4">
                            <button class="text-blue-500 hover:underline">
                                View
                            </button>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center text-gray-400">
                            No data available
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>




        </div>

    </div>


    @endsection
</body>

</html>