<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
    <title>{{ isset($bill) ? 'Edit Bill' : 'Add Bill' }}</title>
</head>

<body>
    @extends('layouts.stock_layout')

    @section('title', isset($bill) ? 'Edit Bill' : 'Add Bill')
    @section('content')
    <div class="p-6">

        {{-- Success/Error Messages --}}
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <h1 class="text-2xl font-semibold mb-6">{{ isset($bill) ? 'Edit Bill' : 'Add Bill' }}</h1>

        <div class="bg-white rounded-xl shadow p-6">
            <form method="POST"
                action="{{ isset($bill) ? route('stock_in.update',$bill->id) : route('stock_in.store') }}"
                id="billForm">
                @csrf
                @if(isset($bill))
                @method('PUT')
                @endif
                {{-- Supplier & Employee --}}
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="text-sm text-gray-600">Select Supplier <span class="text-red-500">*</span></label>
                        <select name="supplier_id" class="w-full border rounded-lg p-2 mt-1" required>
                            <option value="">Select Supplier</option>
                            @foreach ($supplier as $sup)
                            <option value="{{ $sup->id }}"
                                {{ (old('supplier_id',$bill->supplier_id ?? '') == $sup->id) ? 'selected' : '' }}>
                                {{ $sup->s_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Employee Name</label>
                        <div class="w-full border rounded-lg p-2 mt-1 bg-gray-50">
                            <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                            {{ Auth::user()->name }}
                        </div>
                    </div>
                </div>

                <div class="flex gap-8 mb-6">
                    {{-- Payment Method --}}
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Payment Method <span class="text-red-500">*</span></p>
                        <div class="flex gap-4">
                            <label class="flex items-center">
                                <input type="radio" name="po_payment" value="cash"
                                    {{ old('po_payment',$bill->po_payment ?? '') == 'cash' ? 'checked' : '' }} required
                                    class="mr-2">
                                Cash
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="po_payment" value="transfer"
                                    {{ old('po_payment',$bill->po_payment ?? '') == 'transfer' ? 'checked' : '' }}
                                    class="mr-2">
                                Transfer
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="po_payment" value="credit"
                                    {{ old('po_payment',$bill->po_payment ?? '') == 'credit' ? 'checked' : '' }}
                                    class="mr-2">
                                Credit
                            </label>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Status <span class="text-red-500">*</span></p>
                        <div class="flex gap-4">
                            <label class="flex items-center">
                                <input type="radio" name="po_status" value="pending" required class="mr-2">
                                Pending
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="po_status" value="completed" class="mr-2">
                                Paid
                            </label>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Transaction <span class="text-red-500">*</span></p>
                        <div class="flex gap-4">
                            <label class="flex items-center">
                                <input type="radio" name="po_status" value="pending" required class="mr-2">
                                Store Pickup
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="po_status" value="completed" class="mr-2">
                                Seller Own Fleet
                            </label>
                        </div>
                    </div>

                    {{-- วันครบกำหนดชำระ --}}
                    <div>
                        <p class="text-sm text-gray-600 mb-2">วันครบกำหนดชำระ</p>
                        <input type="date" name="due_date" value=""
                            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    {{-- วันที่ชำระ --}}
                    <div>
                        <p class="text-sm text-gray-600 mb-2">วันที่ชำระ</p>
                        <input type="date" name="payment_date" value=""
                            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>


                {{-- Products List Header --}}
                <div class="flex justify-between items-center mb-3 mt-8">
                    <h2 class="text-sm text-gray-500 font-semibold tracking-wide">
                        PRODUCTS LIST
                    </h2>
                    <button type="button" onclick="openProductModal()"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                        + Add Product
                    </button>
                </div>

                {{-- Products Table --}}
                <div class="border rounded-lg overflow-hidden mb-6">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th class="p-3 text-left">PRODUCT</th>
                                <th class="p-3 text-center">QUANTITY</th>
                                <th class="p-3 text-center">UNIT</th>
                                <th class="p-3 text-center">COST (Per Unit)</th>
                                <th class="p-3 text-center">EXP DATE</th>
                                <th class="p-3"></th>
                            </tr>
                        </thead>
                        <tbody id="product-table">

                            @if(isset($items))
                            @foreach($items as $item)

                            <tr>

                                <td class="p-3">
                                    {{ $item->p_name }}
                                    <input type="hidden" name="product_id[]" value="{{ $item->product_id }}">
                                </td>

                                <td>
                                    <input type="number" name="pd_quantity[]" value="{{ $item->pd_quantity }}"
                                        class="border p-1 rounded">
                                </td>

                                <td class="p-3 text-center">
                                    <select
                                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">-- เลือกหน่วย --</option>
                                        <option value="pallet">พาเลท</option>
                                        <option value="crate">ลัง</option>
                                        <option value="pack">แพ็ค</option>
                                    </select>
                                </td>

                                <td>
                                    <input type="number" name="pd_cost_per_pack[]" value="{{ $item->pd_cost_per_pack }}"
                                        class="border p-1 rounded">
                                </td>

                                <td>
                                    <input type="date" name="exp_date[]" value="{{ $item->exp_date }}"
                                        class="border p-1 rounded">
                                </td>

                                <td>
                                    <button type="button" onclick="removeProduct(this)"
                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                        Remove
                                    </button>
                                </td>

                            </tr>

                            @endforeach
                            @endif

                        </tbody>
                    </table>
                </div>

                {{-- Total & Buttons --}}
                <div class="flex justify-end">
                    <div class="w-full md:w-1/2">
                        <div class="bg-gray-50 rounded-lg p-4 flex justify-between items-center mb-4">
                            <span class="text-gray-600 font-medium">TOTAL AMOUNT</span>
                            <span class="text-gray-400 text-sm">(Calculated on save)</span>
                        </div>

                        <div class="space-y-3">
                            <button type="submit"
                                class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
                                {{ isset($bill) ? 'Update Bill' : 'Save Bill' }}
                            </button>
                            <a href="{{ route('suppliers') }}"
                                class="block w-full border py-3 rounded-lg text-center hover:bg-gray-50">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <!-- PRODUCT MODAL -->
    <div id="productModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
        <div class="bg-white w-[600px] max-w-[90%] rounded-lg p-6 max-h-[80vh] overflow-y-auto">

            <h2 class="text-lg font-semibold mb-4">Select Product</h2>

            {{-- Search & Filter Form --}}
            <div class="mb-4">
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <input type="text" id="productSearch" name="search" placeholder="Search product..."
                        value="{{ request('search') }}"
                        class="border rounded-lg p-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <select id="categoryFilter" name="category_id"
                        class="border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                        <option value="{{ strtolower($cat->category_name) }}"
                            {{ request('category_id') == strtolower($cat->category_name) ? 'selected' : '' }}>
                            {{ $cat->category_name }}
                        </option>

                        @endforeach
                    </select>
                </div>

                <button type="button"
                    class="w-full bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-200">
                    Search
                </button>


                {{-- Product List --}}
                <div class="space-y-3 h-[300px] overflow-y-auto">
                    @forelse ($products as $product)
                    <div class="product-item flex justify-between items-center border rounded-lg p-3 hover:bg-gray-50"
                        data-category="{{ strtolower($product->category->category_name ?? '') }}">
                        <div>
                            <p class="font-medium">{{ $product->p_name }}</p>
                            <p class="text-xs text-gray-500">{{ $product->category->category_name ?? 'No Category' }}
                            </p>
                        </div>
                        <button type="button"
                            onclick="addProduct('{{ $product->id }}', '{{ addslashes($product->p_name) }}')"
                            class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                            + Add
                        </button>
                    </div>
                    @empty
                    <p class="text-center text-gray-500 py-8">No products found</p>
                    @endforelse
                </div>

                <div class="flex justify-end mt-4">
                    <button type="button" onclick="closeProductModal()"
                        class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Track added products to prevent duplicates


    function openProductModal() {
        document.getElementById("productModal").classList.remove("hidden");
        document.getElementById("productModal").classList.add("flex");
    }

    function closeProductModal() {
        document.getElementById("productModal").classList.add("hidden");
        document.getElementById("productModal").classList.remove("flex");
    }

    function addProduct(id, name) {
        // check duplicate product
        let existingProducts = document.querySelectorAll('input[name="product_id[]"]');
        let isDuplicate = false;

        existingProducts.forEach(function(item) {
            if (item.value == id) {
                isDuplicate = true;
            }
        });

        if (isDuplicate) {
            Swal.fire({
                title: "Product already exists",
                text: "Do you want to add it again?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Add",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                insertProductRow(id, name);
            });

            return;
        }
        // Check if product already added

        let table = document.getElementById("product-table");
        let today = new Date().toISOString().split('T')[0];

        let row = `
                <tr class="border-t" data-product-id="${id}">
                    <td class="p-3">
                        ${name}
                        <input type="hidden" name="product_id[]" value="${id}">
                    </td>
                    <td class="p-3 text-center">
                        <input
                            type="number"
                            min="1"
                            name="pd_quantity[]"
                            value="1"
                            class="border rounded w-20 text-center p-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                    </td>
                    <td class="p-3 text-center">
    <select class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <option value="">-- Select Unit --</option>
        <option value="pallet">Pallet</option>
        <option value="box">Box</option>
        <option value="pack">Pack</option>
    </select>
</td>
                    <td class="p-3 text-center">
                        <input
                            type="number"
                            min="0"
                            step="0.01"
                            name="pd_cost_per_pack[]"
                            placeholder="0.00"
                            class="border rounded w-24 text-center p-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                    </td>
                    <td class="p-3 text-center">
                        <input
                            type="date"
                            name="exp_date[]"
                            min="${today}"
                            class="border rounded w-32 p-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                    </td>
                    <td class="p-3 text-center">
                        <button
                            type="button"
                            onclick="removeProduct(this, '${id}')"
                            class="text-red-500 hover:text-red-700 text-xl font-bold"
                        >
                            ✕
                        </button>
                    </td>
                </tr>`;

        table.insertAdjacentHTML("beforeend", row);

        closeProductModal();
    }

    function removeProduct(btn) {
        btn.closest('tr').remove();
    }

    // Form validation before submit
    document.getElementById('billForm').addEventListener('submit', function(e) {
        let table = document.getElementById("product-table");
        if (table.children.length === 0) {
            e.preventDefault();
            alert('Please add at least one product!');
            return false;
        }
    });


    // search + category filter
    const searchInput = document.getElementById("productSearch");
    const categoryFilter = document.getElementById("categoryFilter");

    function filterProducts() {

        let keyword = searchInput.value.toLowerCase();
        let category = categoryFilter.value.toLowerCase();

        let products = document.querySelectorAll(".product-item");

        products.forEach(function(product) {

            let text = product.querySelector("p.font-medium").innerText.toLowerCase();
            let productCategory = product.dataset.category;

            let matchSearch = text.startsWith(keyword);
            let matchCategory = category === "" || productCategory === category;

            if (matchSearch && matchCategory) {
                product.style.display = "flex";
            } else {
                product.style.display = "none";
            }

        });

    }
    searchInput.addEventListener("keyup", filterProducts);
    categoryFilter.addEventListener("change", filterProducts);

    function insertProductRow(id, name) {

        let table = document.getElementById("product-table");
        let today = new Date().toISOString().split('T')[0];

        let row = `
    <tr class="border-t">
        <td class="p-3">
            ${name}
            <input type="hidden" name="product_id[]" value="${id}">
        </td>
        <td class="p-3 text-center">
            <input type="number" min="1" name="pd_quantity[]" value="1"
            class="border rounded w-20 text-center p-1">
        </td>
        <td class="p-3 text-center">
            <input type="number" min="0" step="0.01" name="pd_cost_per_pack[]"
            class="border rounded w-24 text-center p-1">
        </td>
        <td class="p-3 text-center">
            <input type="date" name="exp_date[]" min="${today}"
            class="border rounded w-32 p-1">
        </td>
        <td class="p-3 text-center">
            <button type="button"
                onclick="removeProduct(this)"
                class="text-red-500 text-xl font-bold">
                ✕
            </button>
        </td>
    </tr>`;

        table.insertAdjacentHTML("beforeend", row);

        closeProductModal();
    }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @endsection

</body>

</html>