
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
    <title>Inventory</title>
</head>
<body>
    
@extends('layouts.stock_layout')

@section('title', 'Inventory')

@section('content')

{{-- <div class="min-h-screen bg-gray-50 p-8"> --}}
<div class="max-w-5xl mx-auto">

@if($mode == 'list')
{{-- SEARCH --}}

    <div class="bg-white p-4 rounded-xl shadow mb-6">
        <form method="GET" action="{{ route('inventory') }}"
              class="flex items-center gap-6">

            <div class="flex-1">
                <input type="text" name="search"
                    placeholder="Search"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300">
            </div>

            <select name="category_id"
                class="px-4 py-3 rounded-xl border border-gray-300">
                <option value="">All Product</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->category_name }}
                    </option>
                @endforeach
            </select>

            <!-- Stock -->
            <select name="stock_status" class="px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400">
                <option value="">In Stock</option>
                <option value="low_stock">Low Stock</option>
                <option value="out_stock">Out of Stock</option>
            </select>

            <a href="{{ route('inventory', ['mode' => 'add']) }}"
               class="bg-blue-600 text-white px-6 py-3 rounded-xl shadow hover:bg-blue-700 transition">
                + Add New Product
            </a>

        </form>
    </div>
    </div>

@else

    
    <!-- ADD PRODUCT PAGE -->

     <div class="max-w-4xl mx-auto"> 
        <!-- Header --> 
        <div class="mb-8"> 
            <h1 class="text-2xl font-semibold text-gray-800">Add New Product</h1>
             <p class="text-sm text-gray-500 mt-1">Create and manage your store inventory efficiently</p>
         </div> 
         <!-- Card -->
          <div class="bg-white shadow-sm rounded-2xl p-8 border border-gray-100">
             <form method="POST" action="">
                 @csrf 
                 <!-- General Info -->
                  <div> 
                <h2 class="text-sm font-semibold text-gray-400 tracking-wider uppercase mb-6"> General Information </h2>
                 <!-- Product Name -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2"> Product Name </label>
                    <input type="text" name="name" class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="e.g. Sparkling Mineral Water 500ml">
                </div>
                <!-- Category -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2"> Category </label>
                    <select name="category_id" class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}"> {{ $category->category_name }} </option>
                        @endforeach </select> </div>
                        <!-- Price Row -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6"> <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2"> Cost Price </label>
                            <input type="number" step="0.01" name="cost_price" class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>
                        
                        <div> <label class="block text-sm font-medium text-gray-700 mb-2"> Case Price </label>
                            <input type="number" step="0.01" name="case_price" class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>
                        
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2"> Quantity </label>
                                    <input type="number" name="quantity" class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                                        </div>
                                    </div>
                                <!-- Expiration Date -->
                                
                                <div class="mb-8">
                                    <label class="block text-sm font-medium text-gray-700 mb-2"> Expiration Date </label>
                                        <input type="date" name="expiration_date" class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                                            </div>
                                        </div>
                                    <!-- Buttons -->
                                    
                                    <div class="flex justify-end space-x-4">
                                        <a href="{{ route('inventory') }}" class="px-6 py-2 text-sm rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 transition"> Cancel </a>
                                            <button type="submit" class="px-6 py-2 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition shadow-sm"> Save Product
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
             {{-- </div> --}}
@endif
@endsection
</body>
</html>