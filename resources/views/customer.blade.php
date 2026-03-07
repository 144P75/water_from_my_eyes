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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
                <button
                    class="w-full sm:w-auto flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-white px-4 py-2 rounded-lg shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                    <span class="material-icons-outlined text-lg">add</span>
                    Add Customer</button>

            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-700">
                        <!-- <th class="p-4 pl-6 w-10">
                            <input class="rounded border-gray-300 text-primary focus:ring-primary/25 dark:bg-gray-700 dark:border-gray-600 dark:checked:bg-primary" type="checkbox" />
                        </th> -->
                        <th class="p-4 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Customer Name</th>
                        <th class="p-4 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Customer ID</th>
                        <th class="p-4 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Phone Number</th>
                        <th class="p-4 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="p-4 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Address</th>
                        <th class="p-4 text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider text-right pr-8">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                    @foreach($customers as $customer)
                    <tr class="group hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">

                        <td class="p-4 font-medium text-gray-800 dark:text-gray-200">{{ $customer->c_name }}</td>
                        <td class="p-4 text-gray-600 dark:text-gray-400 font-mono text-sm">{{ $customer->id }}</td>
                        <td class="p-4 text-gray-600 dark:text-gray-400">{{ $customer->c_phone }}</td>
                        <td class="p-4 text-gray-600 dark:text-gray-400">{{ $customer->c_email }}</td>
                        <td class="p-4 text-gray-600 dark:text-gray-400">{{ $customer->c_address }}</td>
                        <td class="p-4 text-right pr-6">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ url('customer_detail/' . $customer->id) }}" class="text-gray-400 hover:text-primary dark:text-gray-500 dark:hover:text-primary transition-colors">
                                    <span class="material-icons-outlined text-[20px]">edit_note</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
    </div>


    <div class="modal fade" id="addCustomerModal" tabindex="-1">
        <div div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">


                <div class="modal-header">
                    <h2 class="text-lg font-semibold mb-4">CUSTOMER INFORMATION</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('customers.addcus') }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="mb-4">
                            <label class="block text-sm text-gray-700 mb-1">Customer Name</label>
                            <input type="text" name="c_name" placeholder="e.g. Jane" class="w-full border rounded-lg p-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm text-gray-700 mb-1">Email</label>
                            <input type="email" name="c_email" placeholder="e.g. Jane@gmail.com" class="w-full border rounded-lg p-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm text-gray-700 mb-1">Phone</label>
                            <input type="text" name="c_phone" placeholder="e.g. (123) 456-7890" class="w-full border rounded-lg p-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm text-gray-700 mb-1">Address</label>
                            <input type="text" name="c_address" placeholder="e.g. 123 Main St, City, State" class="w-full border rounded-lg p-2" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Add</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
    @endsection
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
<!-- <script>
    function openCustomerModal() {
        document.getElementById("customerModal").classList.remove("hidden")
    }

    function closeCustomerModal() {
        document.getElementById("customerModal").classList.add("hidden")
    }
</script> -->

</html>