<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Customer Detail</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#4482FF",
                        "primary-light": "#EEF4FF",
                        "background-page": "#F7F9FC",
                        "text-main": "#1A1D1F",
                        "text-muted": "#6F767E",
                        "border-base": "#EFEFEF",
                    },
                    fontFamily: {
                        sans: ["Inter", "sans-serif"],
                    },
                },
            },
        };
    </script>
    <style>
        body {
            font-family: "Public Sans", sans-serif;
        }
    </style>
</head>

<body class="bg-background-page text-text-main font-sans min-h-screen">
    @extends('layouts.stock_layout')
    @section('title', 'Customers')
    @section('content')
    <div class="h-screen overflow-hidden">


        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-y-auto w-full ">
            <!-- Header -->
            <!-- Page Content -->
            <div class="p-2 max-w-5xl mx-auto w-full space-y-8">
                <!-- Customer Profile Card -->
                <div class=" flex justify-left">
                    <a href="{{ route('customers') }}" class="text-blue-500 hover:text-blue-800 font-medium text-sm ">Back</a>
                </div>
                {{-- <a href="{{ route('customers') }}" class="text-slate-600 hover:text-slate-800 mb-4 inline-block">
                    ← Back to Inventory
                </a> --}}
                <section class="bg-white rounded-[2rem] shadow-sm border border-border-base overflow-hidden">
                    <div class="flex flex-col md:flex-row">
                        <div class="w-full p-8">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-y-8 gap-x-12">
                            {{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-6"> --}}
                                <div class="md:col-span-3 pb-6 border-b border-border-base flex items-center justify-between">
                                    <div>
                                        <!-- <h3 class="text-2xl font-bold text-text-main">Jane Cooper</h3> -->
                                        <h3 class="text-2xl font-bold text-text-main">{{ $customer->c_name }}</h3>
                                    </div>
                                    <button class="flex items-center gap-2 bg-white border border-primary text-primary hover:bg-primary hover:text-white px-6 py-2.5 rounded-xl transition-all duration-200 font-semibold text-sm shadow-sm"
                                        data-bs-toggle="modal" data-bs-target="#editCustomerModal">
                                        <span class="material-symbols-outlined text-lg">edit_note</span>
                                        Edit Details
                                    </button>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-text-muted uppercase tracking-widest mb-1">Customer ID</p>
                                    <p class="text-lg font-semibold text-text-main">#{{ str_pad($customer->id, 5, '0', STR_PAD_LEFT) }}</p>
                                </div>

                                <div>
                                    <p class="text-xs font-bold text-text-muted uppercase tracking-widest mb-1">Phone Number</p>
                                    <p class="text-lg font-semibold text-text-main">{{ $customer->c_phone }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-text-muted uppercase tracking-widest mb-1">Email Address</p>
                                    <p class="text-lg font-semibold text-text-main">{{ $customer->c_email }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <p class="text-xs font-bold text-text-muted uppercase tracking-widest mb-1">Address</p>
                                    <p class="text-lg font-semibold text-text-main">{{ $customer->c_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- History Table -->
                <section class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-text-main">Credit Usage History</h2>
                    </div>
                    <div class="bg-white rounded-[2rem] shadow-sm border border-border-base overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="border-b border-border-base">
                                        <th class="p-6 text-xs font-medium text-text-muted uppercase">Date</th>
                                        <th class="p-6 text-xs font-medium text-text-muted uppercase">Invoice No.</th>
                                        <th class="p-6 text-xs font-medium text-text-muted uppercase">Amount</th>
                                        <th class="p-6 text-xs font-medium text-text-muted uppercase">Employee</th>
                                        <th class="p-6 text-xs font-medium text-text-muted uppercase">Status</th>
                                        <!-- <th class="p-6 text-xs font-medium text-text-muted uppercase text-right pr-12">Action</th> -->
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border-base">
                                    @foreach($purchases as $item)
                                    <tr class="group hover:bg-background-page transition-colors">
                                        <td class="p-6 font-medium text-text-main">{{ $item->created_at }}</td>
                                        <td class="p-6 text-text-muted font-mono text-sm">#{{ str_pad($item->invoice, 3, '0', STR_PAD_LEFT) }}</td>
                                        <td class="p-6 text-text-main font-bold">${{ number_format($item->amount, 2) }}</td>
                                        <td class="p-6 text-text-muted">{{ $item->employee_name }}</td>
                                        <td class="p-6">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">{{ $item->status }}</span>
                                        </td>
                                        <!-- <td class="p-6 text-right pr-12">
                                            <div class="flex items-center justify-end gap-3 opacity-40 group-hover:opacity-100 transition-opacity">
                                                <button class="text-text-muted hover:text-primary"><span class="material-symbols-outlined">visibility</span></button>
                                            </div>
                                        </td> -->
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                <!-- Action Footer -->

            </div>
        </main>
    </div>
    <div class="modal fade" id="editCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="text-lg font-semibold mb-4">CUSTOMER INFORMATION</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="mb-4">
                        <label class="block text-sm text-gray-700 mb-1">Customer Name</label>
                        <input type="text" name="c_name" value="{{ $customer->c_name }}" class="w-full border rounded-lg p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm text-gray-700 mb-1">Email</label>
                        <input type="text" name="c_email" value="{{ $customer->c_email }}" class="w-full border rounded-lg p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm text-gray-700 mb-1">Phone</label>
                        <input type="text" name="c_phone" value="{{ $customer->c_phone }}" class="w-full border rounded-lg p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm text-gray-700 mb-1">Address</label>
                        <input type="text" name="c_address" value="{{ $customer->c_address }}" class="w-full border rounded-lg p-2" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
    @endsection
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
