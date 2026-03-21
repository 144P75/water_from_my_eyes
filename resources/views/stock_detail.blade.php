<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
    <title>Stock Detail</title>
</head>

<body>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @extends('layouts.stock_layout')
    @section('title', 'Stock Detail')
    @section('content')
    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Cannot Edit Bill',
            text: '{{ session("error") }}',
            confirmButtonText: 'OK'
        });
    </script>
    @endif

    <!-- Main Content: Bill Detail Section -->
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header Actions -->
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-800">Bill Detail</h2>


            <div class="flex gap-3">
                @if(isset($bill) && !$stockUsed)
                <a href="{{ route('stock_in.edit',$bill->id) }}"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
                    Edit
                </a>
                <form action="{{ route('stock_in.destroy',$bill->id) }}" method="POST"
                    onsubmit="return confirm('Delete this bill?')">
                    @csrf
                    @method('DELETE')

                    <button
                        class="px-6 py-2 border border-red-200 text-red-600 rounded-lg hover:bg-red-50">
                        Delete
                    </button>

                </form>
                @endif

            </div>
        </div>

        <div class="p-8">
            <!-- Bill Info Grid -->
            <div class="mb-10">
                <div class="flex items-center gap-2 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">Bill Info <div class="inline-block px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full">  Pending</div></h3>

                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Supplier Name</p>
                        <p class="text-gray-700 font-medium">{{ $bill->supplier_name ?? '' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Supplier Phone</p>
                        <p class="text-gray-700 font-medium">{{ $bill->s_phone ?? '' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Supplier Email </p>
                        <p class="text-gray-700 font-medium">{{ $bill->s_email ?? '' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Employee Name</p>
                        <p class="text-gray-700 font-medium">{{ $bill->employee_name ?? '' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Date</p>
                        <p class="text-gray-700 font-medium">{{ $bill->po_date ?? '' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Payment Method</p>
                        <div class="flex items-center gap-2 text-gray-700 font-medium">
                            <span>{{ $bill->po_payment ?? '' }}</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Payment Date</p>
                        <div class="flex items-center gap-2 text-gray-700 font-medium">
                            <span>--</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Due Date</p>
                        <div class="flex items-center gap-2 text-gray-700 font-medium">
                            <span>2026-06-30</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Transaction</p>
                        <div class="flex items-center gap-2 text-gray-700 font-medium">
                            <span>Seller Own Fleet</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product List Table -->
            <div>
                <div class="flex items-center gap-2 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">รายการสินค้าที่เข้าร้าน</h3>
                </div>

                <div class="border border-gray-100 rounded-xl overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="p-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Product Name</th>
                                <th class="p-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Quantity</th>
                                <th class="p-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Box</th>
                                <th class="p-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Unit Price (ราคาต่อหน่วย)</th>
                                <th class="p-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Total Price (ราคารวม)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($items as $item)
                            <tr>
                                <td class="p-4 text-gray-700">{{ $item->product_name }}</td>
                                <td class="p-4 text-gray-600 text-center">{{ $item->pd_quantity }}</td>
                                <td class="p-4 text-gray-600 text-center">Box</td>
                                <td class="p-4 text-gray-600 text-right">฿{{ number_format($item->pd_cost_per_pack, 2) }}</td>
                                <td class="p-4 text-gray-800 font-bold text-right">฿{{ number_format($item->total, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-blue-50/30">
                                <td colspan="3" class="p-6 text-right font-bold text-gray-600">TOTAL AMOUNT:</td>
                                <td class="p-6 text-right text-2xl font-bold text-blue-600">{{ number_format($items->sum('total'),2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endsection
    <script>
function confirmDelete(id) {

    Swal.fire({
        title: 'Delete Bill?',
        text: "This action cannot be undone.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it'
    }).then((result) => {

        if (result.isConfirmed) {

            let form = document.getElementById('delete-form');
            form.action = '/stock_in/' + id;
            form.submit();

        }

    });
}
</script>

</body>

</html>
