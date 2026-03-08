<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Sales</title>
</head>

<body>
    @extends('layouts.stock_layout')

    @section('title', 'Sales')
    @section('content')

        <div class="">

            <!-- SEARCH -->
            <!-- SEARCH + FILTER -->
            <div class="bg-white p-4 rounded-2xl shadow mb-6">
                <form method="GET" class="flex items-center gap-4">

                    <!-- Search -->
                    <div class="flex-1">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-400 outline-none">
                    </div>

                    <!-- Category -->
                    <select name="category_id"
                        class="border border-gray-200 rounded-xl px-4 py-2 w-48 focus:ring-2 focus:ring-blue-400">

                        <option value="">All Product</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->category_name }}
                            </option>
                        @endforeach

                    </select>

                    <!-- Stock Filter -->
                    <select name="stock" class="border border-gray-200 rounded-xl px-4 py-2 w-40">

                        <option value="">Status</option>
                        <option value="in">In Stock</option>
                        <option value="low">Low Stock</option>
                        <option value="out">Out of Stock</option>

                    </select>

                    <button class="bg-blue-600 text-white px-6 py-2 rounded-xl hover:bg-blue-700 transition">
                        Search
                    </button>

                </form>
            </div>

            <!--  MAIN GRID -->
            <div class="grid grid-cols-3 gap-6">

                <!--  LEFT SIDE  -->
                <div class="col-span-2">

                    <h2 class="text-xl font-semibold mb-4">Product List</h2>

                    <div class="bg-white rounded-2xl shadow overflow-hidden">

                        <table class="w-full text-sm">

                            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4 text-left">Product</th>
                                    <th class="px-6 py-4 text-left">Stock</th>
                                    <th class="px-6 py-4 text-left">Status</th>
                                    <th class="px-6 py-4 text-left">Price</th>
                                    <th class="px-6 py-4 text-left">Qty</th>
                                    <th class="px-6 py-4 w-24"></th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">

                                @foreach ($products as $product)
                                    <tr class="hover:bg-gray-50">

                                        <td class="px-6 py-4 font-medium text-gray-700">
                                            {{ $product->p_name }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $product->stocks->sum('quantity_remaining') }}
                                        </td>

                                        <td class="px-6 py-4">
                                            @php
                                                $totalStock = $product->stocks->sum('quantity_remaining');
                                            @endphp

                                            @if ($totalStock > 20)
                                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs">
                                                    In Stock
                                                </span>
                                            @elseif ($totalStock > 0)
                                                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-xs">
                                                    Low Stock
                                                </span>
                                            @else
                                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs">
                                                    Out Of Stock
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 font-semibold">
                                            ฿{{ number_format($product->p_price, 2) }}
                                        </td>


                                        <!-- QTY -->
                                        <td class="px-6 py-4 w-24">

                                            <div class="flex items-center gap-2">

                                                <button type="button" onclick="decreaseQty({{ $product->id }})"
                                                    class="bg-gray-200 px-2 py-1 rounded hover:bg-gray-300 text-sm">
                                                    -
                                                </button>

                                                <input id="qty-{{ $product->id }}" type="number" value="1"
                                                    min="1"
                                                    class="qty-input w-10 text-center border rounded py-1 text-sm">

                                                <button type="button" onclick="increaseQty({{ $product->id }})"
                                                    class="bg-gray-200 px-2 py-1 rounded hover:bg-gray-300 text-sm">
                                                    +
                                                </button>
                                                <br>
                                                <br>
                                                <button class="add-btn" data-id="{{ $product->id }}"
                                                    data-name="{{ $product->p_name }}"
                                                    data-price="{{ $product->p_price }}"
                                                    data-stock="{{ $product->stocks->sum('quantity_remaining') }}"
                                                    onclick="addToCart(this)">
                                                    ADD
                                                </button>

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                        <div class="p-4">
                            {{ $products->links() }}
                        </div>

                    </div>

                </div>

                <!--  RIGHT SIDE  -->
                <div>

                    <div class="bg-white p-6 rounded-xl shadow space-y-4">

                        <div class="flex justify-between items-center mb-3">
                            <h2 class="text-xl font-semibold">Current Order</h2>
                            <form id="saleForm" action="{{ route('complete.sale') }}" method="POST">
                                @csrf

                                <input type="hidden" name="cart_data" id="cart_data">
                                <input type="hidden" name="change" id="change_hidden">
                                <button type="button"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-2xl transition duration-200"
                                    data-bs-toggle="modal" data-bs-target="#customerModal">
                                    Customer
                                </button>
                        </div>
                        <input type="text" id="selectedCustomer" placeholder="Select customer" class="form-control"
                            readonly>

                        <input type="hidden" name="customer_id" id="customer_id">

                        <div id="cart-items"></div>

                        <div class="flex justify-between items-center mb-3">
                            Payment Method :<select name="payment_method" id="payment_method"
                                class="form-select w-40 rounded-lg">

                                <option value="cash">Cash</option>
                                <option value="transfer">Transfer</option>
                                <option value="credit">Credit</option>

                            </select>
                        </div>

                        <div class="flex items-center justify-between mb-3">
                            <label>Receive :</label>
                            <input type="number" name="receive" id="receive" class="form-control w-40 text-end"
                                placeholder="0.00">
                        </div>

                        <div class="flex items-center justify-between">
                            <label>Change :</label>
                            <input type="text" id="change" class="form-control w-40 text-end bg-gray-200"
                                value="0.00" readonly>
                        </div>

                        <br>

                        <div class="flex justify-between font-bold text-lg">
                            <span>Total</span>
                            <span id="total" class="text-blue-600">฿0.00</span>
                        </div>

                        <button type="button" onclick="submitSale()"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl transition duration-200">
                            Complete Sale
                        </button>

                        </form>
                        {{-- Bottom Buttons --}}
                        <div class="flex gap-4 mt-4">
                            <button onclick="printReceipt(lastOrderId)"
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-2xl shadow-md">
                                Print Receipt
                            </button>

                            <button onclick="clearCart()" type="button"
                                class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-3 rounded-2xl shadow-md transition duration-200">
                                Cancel
                            </button>
                        </div>

                    </div>

                </div>

            </div>

        </div>
        <div class="modal fade" id="customerModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5>Select Customer</h5>
                    </div>

                    <div class="modal-body">

                        @foreach ($customers as $customer)
                            <div class="p-3 border cursor-pointer hover:bg-gray-100"
                                onclick="selectCustomer('{{ $customer->id }}','{{ $customer->c_name }}')">

                                {{ $customer->c_name }}

                            </div>
                        @endforeach

                    </div>

                </div>
            </div>
        </div>

    @endsection
    <script>
        function selectCustomer(id, name) {

            document.getElementById("selectedCustomer").value = name;
            document.getElementById("customer_id").value = id;

            var modal = bootstrap.Modal.getInstance(document.getElementById('customerModal'));
            modal.hide();
        }
    </script>

    <script>
        function increaseQty(id) {
            let input = document.getElementById('qty-' + id);
            input.value = parseInt(input.value) + 1;
        }

        function decreaseQty(id) {
            let input = document.getElementById('qty-' + id);

            if (input.value > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let cart = [];

        function addToCart(button) {

            //  alert("addToCart works");


            let id = button.dataset.id;
            let name = button.dataset.name;
            let price = parseFloat(button.dataset.price);
            let stock = parseInt(button.dataset.stock);

            let qtyInput = document.getElementById("qty-" + id);
            let qty = parseInt(qtyInput.value);
            let lastOrderId = null;

            // เช็ค stock
            if (qty > stock) {
                alert("Stock not enough");
                return;
            }

            let existing = cart.find(item => item.id == id);

            if (existing) {
                existing.qty += qty;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    qty: qty
                });
            }

            renderCart();
        }

        function renderCart() {

            let cartBox = document.getElementById("cart-items");
            let total = 0;

            cartBox.innerHTML = "";

            cart.forEach(item => {

                let subtotal = item.price * item.qty;
                total += subtotal;

                cartBox.innerHTML += `
        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #ddd; padding:8px 0;">

            <div>
                <b>${item.name}</b><br>
                ${item.qty} x ${item.price}
            </div>

            <div style="display:flex; align-items:center; gap:10px;">
                <span>${subtotal.toFixed(2)}</span>

                <button onclick="removeFromCart(${item.id})"
                    style="background:#CBD5E1 ;color:white;border:none;padding:4px 8px;border-radius:4px;">
                    X
                </button>
            </div>

        </div>
        `;
            });

            document.getElementById("total").innerText = "฿" + total.toFixed(2);

        }

        function removeFromCart(id) {

            cart = cart.filter(item => item.id != id);

            renderCart();

        }


        function clearCart() {

            cart = [];

            renderCart();

        }

        function submitSale() {

            if (cart.length === 0) {
                alert("Cart is empty");
                return;
            }

            let customer = document.getElementById("customer_id").value;

            if (!customer) {
                alert("Please select customer");
                return;
            }

            document.getElementById("cart_data").value = JSON.stringify(cart);
            document.getElementById("change_hidden").value =
                document.getElementById("change").value;

            document.getElementById("saleForm").submit();
        }

        function printReceipt(orderId) {

            if (!orderId) {
                alert("Please complete sale first");
                return;
            }

            window.open('/receipt/' + orderId, '_blank');

        }
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const receiveInput = document.getElementById("receive");

            receiveInput.addEventListener("input", function() {

                let receive = parseFloat(this.value) || 0;

                let totalText = document.getElementById("total").innerText;

                // ลบสัญลักษณ์ ฿ ออก
                totalText = totalText.replace("฿", "");

                let total = parseFloat(totalText) || 0;

                let change = receive - total;

                if (change < 0) {
                    change = 0;
                }

                document.getElementById("change").value = change.toFixed(2);

            });

        });
    </script>
    <script>
        let lastOrderId = {{ session('order_id') ?? 'null' }};
    </script>

</body>

</html>
