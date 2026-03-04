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
<!-- @php

$bill = [
    'supplier' => 'Global Beverages Co., Ltd.',
    'invoice' => '#INV-2026-0042',
    'date' => '14 Feb 2026',
    'status' => 'PAID',
    'payment' => 'Bank Transfer'
];

$products = [
    [
        'name' => 'น้ำแร่ธรรมชาติ 600ml (แพ็ค 12)',
        'qty' => 50,
        'price' => 120,
        'total' => 6000
    ],
    [
        'name' => 'ชาเขียวสูตรต้นตำรับ 500ml',
        'qty' => 100,
        'price' => 18.50,
        'total' => 1850
    ],
    [
        'name' => 'เมล็ดกาแฟอาราบิก้า 500g',
        'qty' => 20,
        'price' => 245,
        'total' => 4900
    ],
    [
        'name' => 'กระดาษชำระแบบม้วน (แพ็ค 6)',
        'qty' => 30,
        'price' => 105,
        'total' => 3150
    ]
];

$total = array_sum(array_column($products,'total'));

@endphp -->


<div class="p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-semibold">
            Bill Detail
        </h1>

        <div class="flex gap-3">

            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                Edit
            </button>

            <button class="px-4 py-2 bg-red-100 text-red-600 rounded-lg">
                Delete
            </button>

        </div>

    </div>


    <!-- Bill Information -->
    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <div class="grid grid-cols-5 gap-6 text-sm">

            <div>
                <p class="text-gray-400">SUPPLIER NAME</p>
                <p class="font-medium">{{ $bill['supplier'] }}</p>
            </div>

            <div>
                <p class="text-gray-400">INVOICE NUMBER</p>
                <p class="font-medium">{{ $bill['invoice'] }}</p>
            </div>

            <div>
                <p class="text-gray-400">DATE</p>
                <p class="font-medium">{{ $bill['date'] }}</p>
            </div>

            <div>
                <p class="text-gray-400">STATUS</p>

                <span class="px-3 py-1 text-xs bg-green-100 text-green-600 rounded-full">
                    {{ $bill['status'] }}
                </span>

            </div>

            <div>
                <p class="text-gray-400">PAYMENT METHOD</p>
                <p class="font-medium">{{ $bill['payment'] }}</p>
            </div>

        </div>

    </div>


    <!-- Product Table -->
    <div class="bg-white rounded-xl shadow">

        <div class="p-4 border-b font-semibold">
            รายการสินค้าที่เข้าร้าน
        </div>


        <table class="w-full text-sm">

            <thead class="bg-gray-50 text-gray-600 border-b">

                <tr>
                    <th class="p-4 text-left">Product Name</th>
                    <th class="p-4 text-center">Quantity</th>
                    <th class="p-4 text-center">Unit Price</th>
                    <th class="p-4 text-right">Total Price</th>
                </tr>

            </thead>


            <tbody>

                @foreach($products as $item)

                <tr class="border-b">

                    <td class="p-4">
                        {{ $item['name'] }}
                    </td>

                    <td class="p-4 text-center">
                        {{ $item['qty'] }}
                    </td>

                    <td class="p-4 text-center">
                        {{ number_format($item['price'],2) }}
                    </td>

                    <td class="p-4 text-right font-semibold">
                        {{ number_format($item['total'],2) }}
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>


        <!-- Total -->
        <div class="flex justify-end p-6 bg-gray-50 font-semibold text-lg">

            ยอดรวม :

            <span class="text-blue-600 ml-2">
                {{ number_format($total,2) }}
            </span>

        </div>

    </div>

</div>

@endsection
</body>
</html>