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

@section('title', 'Inventory')
@section('content')
<div class="bg-white p-4 rounded-xl shadow mb-6">
    <form method="GET" action="{{ route('inventory') }}" 
          class="flex items-center gap-6">

        <!-- Search -->
        <div class="flex-1">
            <input type="text" name="search"
                placeholder="Search"
                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none">
        </div>

        <!-- Category -->
        <select name="category_id"
            class="px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400">
            <option value="">All Product</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->category_name }}
                </option>
            @endforeach
        </select>

        <!-- Stock -->
        <select name="stock_status"
            class="px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400">
            <option value="">In Stock</option>
            <option value="low_stock">Low Stock</option>
            <option value="out_stock">Out of Stock</option>
        </select>

        <!-- Add Button -->
        <a href="{{ route('inventory') }}"
           class="bg-blue-600 text-white px-6 py-3 rounded-xl shadow hover:bg-blue-700 transition whitespace-nowrap">
            + Add New Product
        </a>

    </form>
</div>
@endsection
</body>
</html>