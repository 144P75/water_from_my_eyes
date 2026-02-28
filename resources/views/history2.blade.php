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
            👤 User : papapoieiei
          </h2>
          <p class="text-sm mb-1.5 text-gray-700">
            📄 Order ID : <span class="font-semibold">#254876</span>
          </p>
          <p class="text-sm text-gray-400">🗓 April 24, 2026 , 11:13 AM</p>
          <p class="text-sm text-gray-400 mt-1">🧾 Cashier : Pram</p>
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
              <p class="font-semibold text-gray-800">papapoieiei</p>
              <p class="text-gray-500 mt-1">098-888-5544</p>
              <p class="text-gray-500 mt-1">Address : kku 14/6 Khon Kaen</p>
            </div>
          </div>

          <!-- Mini Summary -->
          <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-gray-100 px-5 py-3 text-sm font-semibold text-gray-700">
              Summary
            </div>
            <div class="divide-y text-sm">
              <div class="flex justify-between px-5 py-3 text-gray-600">
                <span>Subtotal</span><span>47,450</span>
              </div>
              <div class="flex justify-between px-5 py-3 text-gray-600">
                <span>Discount</span><span>- 50</span>
              </div>
              <div class="flex justify-between px-5 py-3 text-gray-600">
                <span>VAT (7%)</span><span>3,321</span>
              </div>
              <div class="flex justify-between px-5 py-3 font-semibold text-gray-800">
                <span>Total</span><span>50,771</span>
              </div>
            </div>
          </div>

        </div>

        <!-- Product Lots Table -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
          <div class="flex justify-between items-center px-5 py-3.5 bg-gray-100">
            <span class="text-sm font-semibold text-gray-700">Product Lots (Inventory Batches)</span>
            <a href="#" class="text-blue-500 text-sm hover:underline">View History</a>
          </div>

          <table class="w-full text-sm">
            <thead class="bg-gray-50">
              <tr class="text-gray-400 uppercase text-xs">
                <th class="px-5 py-3 text-left font-medium">Item</th>
                <th class="px-5 py-3 text-left font-medium">Price / Unit</th>
                <th class="px-5 py-3 text-left font-medium">Quantity</th>
                <th class="px-5 py-3 text-left font-medium">Discount</th>
                <th class="px-5 py-3 text-left font-medium">Total</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr class="hover:bg-gray-50">
                <td class="px-5 py-3.5 text-gray-700">product B</td>
                <td class="px-5 py-3.5 text-gray-700">1500</td>
                <td class="px-5 py-3.5 text-gray-700">5</td>
                <td class="px-5 py-3.5 text-gray-700">0</td>
                <td class="px-5 py-3.5 text-gray-700">7500</td>
              </tr>
              <tr class="hover:bg-gray-50">
                <td class="px-5 py-3.5 text-gray-700">product C</td>
                <td class="px-5 py-3.5 text-gray-700">3000</td>
                <td class="px-5 py-3.5 text-blue-500">10</td>
                <td class="px-5 py-3.5 text-gray-700">30</td>
                <td class="px-5 py-3.5 text-gray-700">29970</td>
              </tr>
              <tr class="hover:bg-gray-50">
                <td class="px-5 py-3.5 text-gray-700">product D</td>
                <td class="px-5 py-3.5 text-gray-700">2000</td>
                <td class="px-5 py-3.5 text-gray-700">5</td>
                <td class="px-5 py-3.5 text-gray-700">20</td>
                <td class="px-5 py-3.5 text-gray-700">9980</td>
              </tr>
            </tbody>
            <tfoot>
              <tr class="bg-gray-50">
                <td colspan="5" class="px-5 py-3 text-center text-gray-400 text-sm">
                  Cash: 47450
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
            <span>Subtotal</span><span>47,450</span>
          </div>
          <div class="flex justify-between px-5 py-3.5 text-gray-600">
            <span>Discount</span><span>- 50</span>
          </div>
          <div class="flex justify-between px-5 py-3.5 text-gray-600">
            <span>VAT (7%)</span><span>3,321</span>
          </div>
          <div class="flex justify-between px-5 py-3.5 font-bold text-gray-800">
            <span>Total</span><span>50,771</span>
          </div>
          <div class="flex justify-between px-5 py-3.5 text-gray-600">
            <span>Received</span><span>51,000</span>
          </div>
          <div class="flex justify-between px-5 py-3.5 text-gray-700 items-center">
            <span>Change</span>
            <span class="flex items-center gap-1 text-green-600 font-semibold">
              229 <span class="text-base">💵</span>
            </span>
          </div>
        </div>
      </div>




@endsection
</body>
</html> <!-- No surplus words or unnecessary actions. - Marcus Aurelius -->
