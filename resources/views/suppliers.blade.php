<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <script>
        function checkPhone(){
            let checkP = document.getElementById("s_phone").value
            if(checkP.length != 10){
                alert("เบอร์โทรศัพท์ต้องมีทั้งหมด 10 หลัก")
            }
        }
    </script>
    <title>Stock In</title>
</head>

<body>
    @extends('layouts.stock_layout')

    @section('title', 'Stock In')
    @section('content')
    <div class="p-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold">Stock In</h1>

            <div class="flex gap-3">


                <a href="{{ route('stock_in.create') }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">
                    + Add Bill
                </a>

                <button onclick="openSupplierModal()"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                    + Suppliers
                </button>
            </div>
        </div>


        <!-- Table -->
        <div class="bg-white rounded-xl shadow border overflow-x-auto">

            <table class="w-full min-w-[800px] text-left border-collapse">

                <!-- Table Head -->
                <thead class="border-b bg-gray-50 text-gray-600">
                    <tr>
                        <th class="p-4">Supplier Name</th>

                        <th class="p-4">Total</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Detail</th>
                    </tr>
                </thead>

                <!-- Empty Body -->
                <tbody class="">

                    @forelse($purchaseOrders as $purchaseOrder)

                    <tr class="border-b group hover:bg-gray-50 transition-colors">

                        <td class="p-4">{{ $purchaseOrder->s_name }}</td>

                        <td class="p-4">{{ number_format($purchaseOrder->po_total_cost, 2) }}</td>

                        <td class="p-4">{{ $purchaseOrder->po_date }}</td>

                        <td class="p-4">
                            <a href="{{ url('/stockdetail/' . $purchaseOrder->id) }}" class="text-gray-400 hover:text-primary dark:text-gray-500  transition-colors">
                                    <span class="material-symbols-outlined">description</span>
                            </a>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="p-6 text-center text-gray-400">
                            No supplier data
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- Modal Popup -->
    <div id="supplierModal"
        class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

        <div class="bg-white w-[500px] rounded-xl p-6">

            <h2 class="text-lg font-semibold mb-4">
                SUPPLIER INFORMATION
            </h2>

            <form method="POST" action="{{ route('supplier.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm text-gray-700 mb-1">
                        Supplier Name
                    </label>

                    <input type="text"
                        name="s_name"
                        required
                        placeholder="e.g. Jane"
                        class="w-full border rounded-lg p-2">
                </div>

                <input type="email"
                    name="s_email"
                    required
                    class="w-full border p-2 rounded mb-3"
                    placeholder="Email">

                <input type="tel"
                    name="s_phone"
                    pattern="0[0-9]{10}"
                    id="s_phone"
                    onblur="checkPhone()"
                    required
                    class="w-full border p-2 rounded mb-3"
                    placeholder="Phone">

                <input type="text"
                    name="s_address"
                    required
                    class="w-full border p-2 rounded mb-3"
                    placeholder="Address">

                <div class="flex justify-end gap-2">

                    <button type="button"
                        onclick="closeSupplierModal()"
                        class="px-4 py-2 bg-gray-200 rounded-lg">
                        Cancel
                    </button>

                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                        Save
                    </button>

                </div>

            </form>

        </div>
    </div>


    <script>
        function openSupplierModal() {
            document.getElementById("supplierModal").classList.remove("hidden")
        }

        function closeSupplierModal() {
            document.getElementById("supplierModal").classList.add("hidden")
        }
    </script>
    @endsection
</body>

</html>
