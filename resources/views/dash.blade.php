<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('CSS/nav.css') }}">
    <title>Document</title>
</head>

<body>

    @extends('layouts.stock_layout')

    @section('title', 'Dashboard')

    @section('content')
        <script src="https://cdn.tailwindcss.com"></script>

        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="font-bold text-2xl text-slate-800">Executive Dashboard</h2>
                    <p class="text-slate-500 text-sm">Welcome Back!, This is Data for today</p>
                </div>

            </div>

             <div class="grid grid-cols-4 gap-6 mb-6">

                    <div class="bg-white p-6 rounded-xl shadow">
                        <p class="text-slate-400 text-xs uppercase tracking-wider font-semibold mb-2">Today's Sales</p>
                        <h2 class="text-2xl font-bold text-slate-800 mb-0">฿{{ number_format($todaySales, 2) }}</h2>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow">
                        <p class="text-slate-400 text-xs uppercase tracking-wider font-semibold mb-2">Total Orders</p>
                        <h2 class="text-2xl font-bold text-slate-800 mb-0">{{ number_format($totalOrders) }}</h2>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow">
                        <p class="text-slate-400 text-xs uppercase tracking-wider font-semibold mb-2">Low Stock Items</p>
                        <h2 class="text-2xl font-bold text-slate-800 mb-0">{{ number_format ($lowStock ) }}</h2>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow">
                        <p class="text-slate-400 text-xs uppercase tracking-wider font-semibold mb-2">New Customers</p>
                        <h2 class="text-2xl font-bold text-slate-800 mb-0">{{  number_format($newCustomers) }}</h2>
                    </div>

                </div>


            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="bg-white p-4 rounded-3xl shadow-sm h-100">
                        <div class="mb-4">
                            <h5 class="font-bold text-lg text-slate-800">Sales Revenue</h5>
                            <p class="text-slate-400 text-xs">Net revenue growth over the last 30 days</p>
                        </div>
                        <div style="height: 300px;">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                </div>
                <br>
                <br>
                <div class="col-lg-4">
                    <div class="bg-red-50 p-4 rounded-3xl shadow-sm h-100 border border-red-100">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="font-bold text-red-600 mb-0">! Stock Warnings</h5>
                            <span
                                class="bg-red-200 text-red-700 px-2 py-1 rounded-lg text-xs font-bold">{{ count($stockWarnings) }}
                                Items</span>
                        </div>
                        <div class="space-y-3 overflow-y-auto" style="max-height: 320px;">
                            @foreach ($stockWarnings as $item)
                                <div class="bg-white p-3 rounded-2xl shadow-sm flex justify-between items-center">
                                    <div>
                                        <p class="font-bold text-sm text-slate-800 mb-0">{{ $item->p_name }}</p>
                                        {{-- <p class="text-xs text-slate-400 mb-2">Product ID: #{{ $item->id }}</p> --}}
                                        <div class="w-24 bg-slate-100 rounded-full h-1.5">
                                            <div class="bg-red-500 h-1.5 rounded-full" style="width: 30%"></div>
                                        </div>
                                    </div>
                                    <span class="text-red-500 font-bold text-xs">{{ $item->quantity_remaining }} left</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12">
                    <div class="bg-white p-4 rounded-3xl shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="font-bold text-lg text-slate-800">Top Selling Products</h5>
                            <button class="text-blue-600 font-semibold text-sm hover:underline">View All</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="text-slate-400 font-semibold text-xs py-3 px-4">PRODUCT</th>
                                        <th class="text-slate-400 font-semibold text-xs py-3">SOLD</th>
                                        <th class="text-slate-400 font-semibold text-xs py-3 text-end px-4">REVENUE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topProducts as $p)
                                        <tr class="border-b border-slate-50 last:border-0 hover:bg-slate-50/50 transition">
                                            <td class="py-3 px-4">
                                                <div class="flex items-center gap-3">
                                                    <div
                                                        class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-lg text-slate-400">
                                                        📦</div>
                                                    <span class="font-bold text-slate-700">{{ $p->p_name }}</span>
                                                </div>
                                            </td>
                                            <td class="py-3 text-slate-600 font-medium">{{ number_format($p->sold) }}</td>
                                            <td class="py-3 text-end px-4 font-bold text-blue-600">
                                                ${{ number_format($p->revenue, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('salesChart').getContext('2d');

            // สร้าง Gradient สำหรับกราฟให้เหมือนในรูป
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(36, 99, 235, 0.2)');
            gradient.addColorStop(1, 'rgba(36, 99, 235, 0)');

            let labels = {!! json_encode($salesChart->pluck('date')) !!};
            let data = {!! json_encode($salesChart->pluck('total')) !!};

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Sales',
                        data: data,
                        borderColor: '#2463EB',
                        borderWidth: 3,
                        fill: true,
                        backgroundColor: gradient,
                        tension: 0.4, // ทำให้เส้นโค้งมนแบบในรูป
                        pointRadius: 0 // ซ่อนจุดเพื่อให้ดู Clean
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#94a3b8'
                            }
                        },
                        y: {
                            grid: {
                                borderDash: [5, 5]
                            },
                            ticks: {
                                color: '#94a3b8'
                            }
                        }
                    }
                }
            });
        </script>
    @endpush
</body>

</html>
