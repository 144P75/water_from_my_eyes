<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
</head>

<body>
  @extends('layouts.stock_layout')

  @section('title', 'History Detail')
  @section('content')

  <!-- ===== CONTENT AREA ===== -->
  <div class="flex flex-1 gap-0">

    <!-- LEFT: Main content -->
    <div class="flex-1 p-6 space-y-5">

      <!-- Header Info Card -->
      <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="text-base font-semibold mb-3 text-gray-800">
          👤 User : {{ $order->c_name }}
        </h2>
        <p class="text-sm mb-1.5 text-gray-700">
          📄 Order ID : <span class="font-semibold">#{{ $order->id }}</span>
        </p>
        <p class="text-sm text-gray-400">🗓 {{ \Carbon\Carbon::parse($order->o_date)->format('d M Y H:i') }}</p>
        <p class="text-sm text-gray-400 mt-1">Saleman : {{ $order->cashier }}</p>
      </div>

      <!-- Customer Info + Mini Summary Row -->
      <div class="grid grid-cols-2 gap-5">

        <!-- Customer Info -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
          <div class="bg-gray-100 px-5 py-3 text-sm font-semibold text-gray-700">
            Costomer Info
          </div>
          <div class="p-5 text-sm">
            <div class="w-14 h-14 bg-orange-100 rounded-full flex items-center justify-center text-2xl mb-3">
              👨‍💼
            </div>
            <p class="font-semibold text-gray-800">{{ $order->c_name }}</p>
            <p class="text-gray-500 mt-1">{{ $order->c_phone }}</p>
            <p class="text-gray-500 mt-1">Address : {{ $order->c_address }}</p>
          </div>
        </div>

        <!-- Mini Summary -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
          <div class="bg-gray-100 px-5 py-3 text-sm font-semibold text-gray-700">
            Summary
          </div>
          <div class="divide-y text-sm">
            <div class="flex justify-between px-5 py-3 text-gray-600">
              <span>Subtotal</span>
              <span>{{ number_format($order->total_amount,2) }}</span>
            </div>

          </div>
        </div>

      </div>

      <!-- Product Lots Table -->
      <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="flex justify-between items-center px-5 py-3.5 bg-gray-100">
          <span class="text-sm font-semibold text-gray-700">Product Lots (Inventory Batches)</span>

        </div>

        <table class="w-full text-sm">

    <thead class="bg-gray-50">
        <tr class="text-gray-400 uppercase text-xs">
            <th class="px-5 py-3 text-left font-medium">Item</th>
            <th class="px-5 py-3 text-left font-medium">Price / Unit</th>
            <th class="px-5 py-3 text-left font-medium">Quantity</th>
            <th class="px-5 py-3 text-left font-medium">Total</th>
        </tr>
    </thead>

    <tbody class="divide-y divide-gray-100">

        @forelse($items as $item)

        <tr class="hover:bg-gray-50">
            <td class="px-5 py-3.5 text-gray-700">
                {{ $item->p_name }}
            </td>

            <td class="px-5 py-3.5 text-gray-700">
                {{ number_format($item->unit_price,2) }}
            </td>

            <td class="px-5 py-3.5 text-gray-700">
                {{ $item->quantity }}
            </td>

            <td class="px-5 py-3.5 text-gray-700 font-medium">
                {{ number_format($item->subtotal,2) }}
            </td>
        </tr>

        @empty

        <tr>
            <td colspan="4" class="text-center text-gray-400 py-6">
                No product details available
            </td>
        </tr>

        @endforelse

    </tbody>

    <tfoot>
        <tr class="bg-gray-50">
            <td colspan="4" class="px-5 py-3 text-center text-gray-400 text-sm">
                {{ ucfirst($order->method) }} : {{ number_format($order->receive) }}
            </td>
        </tr>
    </tfoot>

</table>
      </div>

    </div>

    <!-- RIGHT: Summary Sidebar -->
    <div class="w-48 bg-white border-l border-gray-200 flex-shrink-0">
      <div class="bg-gray-100 px-5 py-3.5 text-sm font-semibold text-gray-700 text-center">
        Summary
      </div>
      <div class="divide-y text-sm">
        <div class="flex justify-between px-5 py-3.5 text-gray-600">
          <span>Subtotal</span>
<span>{{ number_format($order->total_amount,2) }}</span>
        </div>
        <div class="border-t"></div>

        <div class="flex justify-between px-5 py-3.5 text-gray-600">
          <span>Received</span>
          <span>{{ number_format($order->receive) }}</span>
        </div>
        <div class="flex justify-between px-5 py-3.5 text-gray-700 items-center">
          <span>Change</span>
          <span class="flex items-center gap-1 text-green-600 font-semibold">
            {{ number_format($order->change) }} <span class="text-base"></span>
          </span>
        </div>
      </div>
    </div>




    @endsection
</body>

</html> <!-- No surplus words or unnecessary actions. - Marcus Aurelius -->