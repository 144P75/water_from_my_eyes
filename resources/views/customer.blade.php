<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/customer.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet" />
    <title>Customers Page</title>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#2563EB", // Blue-600 typical for primary actions
                        "primary-hover": "#1D4ED8",
                        "background-light": "#F3F4F6", // Gray-100
                        "background-dark": "#111827", // Gray-900
                        "card-light": "#FFFFFF",
                        "card-dark": "#1F2937", // Gray-800
                        "text-light": "#374151", // Gray-700
                        "text-dark": "#E5E7EB", // Gray-200
                        "muted-light": "#9CA3AF", // Gray-400
                        "muted-dark": "#6B7280", // Gray-500
                        "border-light": "#E5E7EB", // Gray-200
                        "border-dark": "#374151", // Gray-700
                    },
                    fontFamily: {
                        display: ["Inter", "sans-serif"],
                        body: ["Inter", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "0.5rem",
                    },
                },
            },
        };
    </script>
</head>

<body>
    @extends('layouts.stock_layout')
    @section('title', 'Customers')
    @section('content')
    <div class="bg-card-light dark:bg-card-dark rounded-3xl shadow-sm border border-border-light dark:border-border-dark overflow-hidden">
        <div class="p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-gray-100 dark:border-gray-700">
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">All Customers</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Active Members</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <div class="relative w-full sm:w-auto">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 dark:text-gray-500">
                            <span class="material-icons-outlined text-lg">search</span>
                        </span>
                        <input class="w-full sm:w-64 py-2 pl-9 pr-3 rounded-lg bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 focus:ring-primary/20 text-sm text-gray-600 dark:text-gray-300 placeholder-gray-400 dark:placeholder-gray-500" placeholder="Search" type="text" />
                    </div>
                </div>
                <div class="relative w-full sm:w-auto">
                    <select class="appearance-none w-full sm:w-48 py-2.5 pl-4 pr-10 rounded-lg bg-white dark:bg-card-dark border border-transparent focus:border-primary focus:ring-1 focus:ring-primary text-sm font-medium text-gray-700 dark:text-gray-200 shadow-sm cursor-pointer">
                        <option>All Customers</option>
                        <option>Active Customers</option>
                        <option>Pending Approval</option>
                        <option>Inactive</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500 dark:text-gray-400">
                        <span class="material-icons-outlined">expand_more</span>
                    </div>
                </div>
                <button onclick="openCustomerModal()" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-white px-4 py-2 rounded-lg shadow-sm transition-colors duration-200 font-medium text-sm">
                    <span class="material-icons-outlined text-lg">add</span>
                    Add Customer
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-700">
                        <th class="p-4 pl-6 w-10">
                            <input class="rounded border-gray-300 text-primary focus:ring-primary/25 dark:bg-gray-700 dark:border-gray-600 dark:checked:bg-primary" type="checkbox" />
                        </th>
                        <th class="p-4 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Customer Name</th>
                        <th class="p-4 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Customer ID</th>
                        <th class="p-4 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Phone Number</th>
                        <th class="p-4 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="p-4 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Address</th>
                        <th class="p-4 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider text-right pr-8">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                    <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="p-4 pl-6">
                            <input class="rounded border-gray-300 text-primary focus:ring-primary/25 dark:bg-gray-700 dark:border-gray-600 dark:checked:bg-primary" type="checkbox" />
                        </td>
                        <td class="p-4 font-medium text-gray-800 dark:text-gray-200">Jane Cooper</td>
                        <td class="p-4 text-gray-600 dark:text-gray-400 font-mono text-sm">00160</td>
                        <td class="p-4 text-gray-600 dark:text-gray-400">(66) 84555-0118</td>
                        <td class="p-4 text-gray-600 dark:text-gray-400">jane@gmail.com</td>
                        <td class="p-4 text-gray-600 dark:text-gray-400">United States</td>
                        <td class="p-4 text-right pr-6">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('customer_detail') }}" class="text-gray-400 hover:text-primary dark:text-gray-500 dark:hover:text-primary transition-colors">
                                    <span class="material-icons-outlined text-[20px]">edit_note</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
    </div>

    <!-- Modal Popup -->
<div id="customerModal"
class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

<div class="bg-white w-[500px] rounded-xl p-6">

<h2 class="text-lg font-semibold mb-4">
CUSTOMER INFORMATION
</h2>

<div class="mb-4">
<label class="block text-sm text-gray-700 mb-1">
Customer Name
</label>
<input type="text"
placeholder="e.g. Jane"
class="w-full border rounded-lg p-2">
</div>

<div class="mb-4">
<label class="block text-sm text-gray-700 mb-1">Email</label>
<input type="text" placeholder="e.g. Jane@gmail.com" class="w-full border rounded-lg p-2">
</div>
<div class="mb-4">
<label class="block text-sm text-gray-700 mb-1">Phone</label>
<input type="text" placeholder="e.g. (123) 456-7890" class="w-full border rounded-lg p-2">
</div>
<div class="mb-4">
<label class="block text-sm text-gray-700 mb-1">Address</label>
<input type="text" placeholder="e.g. 123 Main St, City, State" class="w-full border rounded-lg p-2">
</div>

<button onclick="closeCustomerModal()"
class="px-4 py-2 bg-blue-600 text-white rounded-lg">
Done
</button>

</div>
</div>

    @endsection
</body>
<script>
    function openCustomerModal() {
        document.getElementById("customerModal").classList.remove("hidden")
    }

    function closeCustomerModal() {
        document.getElementById("customerModal").classList.add("hidden")
    }
</script>

</html>