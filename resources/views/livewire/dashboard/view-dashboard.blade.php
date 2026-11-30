<div class="container mx-auto mt-5  max-w-full">
    <div class="flex flex-column sm:flex-row flex-wrap space-y-2 sm:space-y-0 items-center justify-between pl-4">
        <div>
            <h3 class="text-3xl font-bold text-gray-900 mt-4">
                Dashboard test
            </h3>
        </div>
    </div>
    
    @if (auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin' || auth()->user()->role === 'osr')
        <div class="mt-8">
            <h2 class="text-xl font-bold text-black mb-4">Top Rank Agent</h2>
        </div>

        <div class=" shadow-lg mt-4 rounded-lg overflow-y-auto overflow-x-auto">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-center text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 sticky top-0 z-10">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            Rank
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Name
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Watches Undelivered
                        </th>     
                        <th scope="col" class="px-6 py-3">
                            Watches Delivered
                        </th>              
                    </tr>
                </thead>

                <tbody>
                    @foreach ($rankedUsers as $index => $user)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-center">
                            <td class="px-6 py-4">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                {{ $user->name }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $user->shipped_quantity }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $user->delivered_quantity }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if (auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin' || auth()->user()->role === 'affiliate' || auth()->user()->role === 'osr')
    <div class="mt-8">
        <h2 class="text-xl font-bold text-black mb-4">Daily Overview</h2>
    </div>
    <div class="grid grid-cols-1 gap-6 pb-10 mt-6 md:grid-cols-2 lg:grid-cols-3">
        <!-- Daily Sales Card -->
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Daily Orders</h3>
            <p class="text-3xl font-bold text-black">{{ $dailyStats['dailyOrders'] }}</p>
        </div>

        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Daily Order Quantity</h3>
            <p class="text-3xl font-bold text-black">{{ $dailyStats['dailyOrderQuantity'] }}</p>
        </div>

        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Daily Amount</h3>
            <p class="text-3xl font-bold text-black">{{ number_format($dailyStats['totalOrderAmount'], 2) }} PHP</p>
        </div>
    </div>

    <div class="mt-8">
        <h2 class="text-xl font-bold text-black mb-4">Sales Overview</h2>
    </div>
    <div class="grid grid-cols-1 gap-6 pb-10 mt-6 md:grid-cols-2 lg:grid-cols-3">
        <!-- Daily Sales Card -->
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Daily Sales</h3>
            <p class="text-3xl font-bold text-black">{{ number_format($salesStats['dailySales'], 2) }} PHP</p>
        </div>

        <!-- Weekly Sales Card -->
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Weekly Sales</h3>
            <p class="text-3xl font-bold text-black">{{ number_format($salesStats['weeklySales'], 2) }} PHP</p>
        </div>

        <!-- Monthly Sales Card -->
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Monthly Sales</h3>
            <p class="text-3xl font-bold text-black">{{ number_format($salesStats['monthlySales'], 2) }} PHP</p>
        </div>

        <!-- Daily Products Out Card -->
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Daily Watches Out</h3>
            <p class="text-3xl font-bold text-black">{{ $productStats['dailyProductsOut'] }}</p>
        </div>

        <!-- Weekly Products Out Card -->
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Weekly Watches Out</h3>
            <p class="text-3xl font-bold text-black">{{ $productStats['weeklyProductsOut'] }}</p>
        </div>

        <!-- Monthly Products Out Card -->
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Monthly Watches Out</h3>
            <p class="text-3xl font-bold text-black">{{ $productStats['monthlyProductsOut'] }}</p>
        </div>

        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Total Sales</h3>
            <p class="text-3xl font-bold text-black">{{ number_format($orderStats['totalSales'], 2) }} PHP</p>
        </div>
    </div>
    @endif

    @if (auth()->user()->role === 'affiliate')
        <section class="mt-8 rounded-lg bg-white p-4 shadow-lg">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
                <h2 class="text-xl font-bold text-black">{{ $weeklyIncentiveChartData['period'] }} Incentive Trend</h2>
                <div>
                    <label for="incentive-status" class="mr-2 text-sm font-medium text-gray-700">Order Status</label>
                    <select id="incentive-status" wire:model.live="incentiveStatus" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="all">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="on_prod">On Production</option>
                        <option value="created">Created</option>
                        <option value="ready_to_ship">Ready to Ship</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                        <option value="canceled">Canceled</option>
                        <option value="returned">Returned</option>
                        <option value="reprocess">Reprocess</option>
                    </select>
                </div>
            </div>
            <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="incentive-from-date" class="block text-sm font-medium text-gray-700">From</label>
                    <input id="incentive-from-date" type="date" wire:model.live="incentiveFromDate" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('incentiveFromDate') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="incentive-to-date" class="block text-sm font-medium text-gray-700">To</label>
                    <input id="incentive-to-date" type="date" wire:model.live="incentiveToDate" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('incentiveToDate') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="mb-4 rounded-lg bg-blue-50 p-4">
                <h3 class="text-sm font-medium text-gray-600">Total Incentive for Selected Range</h3>
                <p class="mt-1 text-2xl font-bold text-blue-700">₱{{ number_format($totalIncentiveAmount, 2) }}</p>
            </div>
            <div class="relative mx-auto h-48 w-full max-w-4xl sm:h-56" wire:ignore>
                <canvas id="weeklyIncentiveChart"></canvas>
            </div>
        </section>

        @script
            <script>
                const weeklyIncentiveData = @json($weeklyIncentiveChartData);
                const weeklyIncentiveChart = new Chart(
                    document.getElementById('weeklyIncentiveChart'),
                    {
                        type: 'line',
                        data: {
                            labels: weeklyIncentiveData.labels,
                            datasets: [{
                                label: weeklyIncentiveData.period + ' Incentive (PHP)',
                                data: weeklyIncentiveData.values,
                                borderColor: 'rgb(37, 99, 235)',
                                backgroundColor: 'rgba(37, 99, 235, 0.15)',
                                tension: 0.25,
                                fill: true,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function (value) {
                                            return '₱' + value;
                                        },
                                    },
                                },
                            },
                        },
                    }
                );

                $wire.on('weekly-incentive-chart-updated', (event) => {
                    weeklyIncentiveChart.data.labels = event.labels;
                    weeklyIncentiveChart.data.datasets[0].data = event.values;
                    weeklyIncentiveChart.data.datasets[0].label = event.period + ' Incentive (PHP)';
                    weeklyIncentiveChart.update();
                });
            </script>
        @endscript
    @endif
    
    <div class="mt-8">
        <h2 class="text-xl font-bold text-black mb-4">Order Overview</h2>
    </div>

    <div class="grid grid-cols-1 gap-6 pb-10 mt-6 md:grid-cols-2 lg:grid-cols-3">
        <!-- New Orders Card -->
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">New Orders</h3>
            <p class="text-3xl font-bold text-black">{{ $orderStats['newOrders'] }}</p>
        </div>

        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">On Production</h3>
            <p class="text-3xl font-bold text-black">{{ $orderStats['onProductionOrders'] }}</p>
        </div>

        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Created Orders</h3>
            <p class="text-3xl font-bold text-black">{{ $orderStats['createdOrders'] }}</p>
        </div>

        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Ready to Ship Orders</h3>
            <p class="text-3xl font-bold text-black">{{ $orderStats['readytoshipOrders'] }}</p>
        </div>

        <!-- Shipped Orders Card -->
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Shipped</h3>
            <p class="text-3xl font-bold text-black">{{ $orderStats['shippedOrders'] }}</p>
        </div>

        <!-- Delivered Orders Card -->
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Delivered</h3>
            <p class="text-3xl font-bold text-black">{{ $orderStats['deliveredOrders'] }}</p>
        </div>

        <!-- Cancelled Orders Card -->
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Cancelled</h3>
            <p class="text-3xl font-bold text-black">{{ $orderStats['cancelledOrders'] }}</p>
        </div>

        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Returned</h3>
            <p class="text-3xl font-bold text-black">{{ $orderStats['returnedOrders'] }}</p>
        </div>

        <div class="p-6 bg-white rounded-lg shadow-md">
            <h3 class="mb-2 text-lg text-gray-500">Reprocess</h3>
            <p class="text-3xl font-bold text-black">{{ $orderStats['reprocessOrders'] }}</p>
        </div>
    </div>

    @if (auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin' || auth()->user()->role === 'osr')
        <div class="mt-8">
            <h2 class="text-xl font-bold text-black mb-4">Page Performance</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 pb-10 mt-6">
            @if(count($chartData) > 0)
                <div class="col-span-1 md:col-span-2 lg:col-span-2 h-full shadow-lg rounded-lg bg-white p-4">
                    <h3 class="text-xl font-semibold mb-2 text-center">Total Watches Delivered</h3>
                    <canvas id="donutChart"></canvas>
                </div>
            @else
                <div class="col-span-1 md:col-span-2 lg:col-span-2 shadow-lg rounded-lg bg-white p-4">
                    <h3 class="text-xl font-semibold mb-2 text-center">No data available for Watches Delivered</h3>
                </div>
            @endif

            @if(count($barChartData) > 0)
                <div class="col-span-1 md:col-span-3 lg:col-span-3 shadow-lg rounded-lg bg-white p-4">
                    <h3 class="text-xl font-semibold mb-2 text-center">Total Watches Delivered</h3>
                    <canvas id="barChart"></canvas>
                </div>
            @else
                <div class="col-span-1 md:col-span-3 lg:col-span-3 h-full shadow-lg rounded-lg bg-white p-4">
                    <h3 class="text-xl font-semibold mb-2 text-center">No data available for Watches Delivered</h3>
                </div>
            @endif
        </div>
        
        <script>
            var barChartData = @json($barChartData);
        
            var labels = barChartData.map(function(item) {
                return item.label;
            });
        
            var data = barChartData.map(function(item) {
                return item.value;
            });
        
            var ctx = document.getElementById('barChart').getContext('2d');
            var barChart = new Chart(ctx, {
                type: 'bar', // Bar chart type
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: [
                            'rgba(255, 99, 132, 2)',
                            'rgba(54, 162, 235, 2)',
                            'rgba(255, 206, 86, 2)',
                            'rgba(75, 192, 192, 2)',
                            'rgba(153, 102, 255, 2)',
                            'rgba(255, 159, 64, 2)',
                            'rgba(201, 203, 207, 2)',
                            'rgba(255, 99, 71, 2)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)',
                            'rgba(201, 203, 207, 1)',
                            'rgba(255, 99, 71, 1)'
                        ],
                        borderWidth: 1,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            callbacks: {
                                label: function(tooltipItem) {
                                    return tooltipItem.raw + ' items';
                                }
                            }
                        }
                    }
                }
            });
        </script>
        
        <script>
            // Get the chart data passed from Livewire
            var chartData = @json($chartData);
        
            // Prepare the labels and values for the chart
            var labels = chartData.map(function(item) {
                return item.label;
            });
        
            var data = chartData.map(function(item) {
                return item.value;
            });
        
            // Create the donut chart
            var ctx = document.getElementById('donutChart').getContext('2d');
            var donutChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        backgroundColor: [
                            'rgba(255, 99, 132, 2)',
                            'rgba(54, 162, 235, 2)',
                            'rgba(255, 206, 86, 2)',
                            'rgba(75, 192, 192, 2)',
                            'rgba(153, 102, 255, 2)',
                            'rgba(255, 159, 64, 2)',
                            'rgba(201, 203, 207, 2)',
                            'rgba(255, 99, 71, 2)'
                        ],
                        data: data,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'right', // Position the legend
                        },
                        tooltip: {
                            callbacks: {
                                label: function(tooltipItem) {
                                    return tooltipItem.raw + ' items';
                                }
                            }
                        }
                    },
                    cutoutPercentage: 90,
                }
            });
        </script>
    @endif
    
    <div class="mt-8">
        <h2 class="text-xl font-bold text-black mb-4">Priority Stock</h2>
    </div>

    <div class="shadow-lg mt-4 rounded-lg overflow-y-auto overflow-x-auto">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-center text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 sticky top-0 z-10">
                <tr>
                    <th scope="col" class="px-6 py-3">Image</th>
                    <th scope="col" class="px-6 py-3">Product</th>
                    <th scope="col" class="px-6 py-3">Code</th>
                    <th scope="col" class="px-6 py-3">Pending Quantity</th>
                    <th scope="col" class="px-6 py-3">Available Quantity</th>
                    <th scope="col" class="px-6 py-3">Insufficient Quantity</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($priorityStockProducts as $product)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-center">
                        <td class="w-44 p-4">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-16 w-16 rounded-lg object-cover mx-auto">
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $product->name }}</td>
                        <td class="px-6 py-4">{{ $product->code }}</td>
                        <td class="px-6 py-4">{{ $product->pending_quantity }}</td>
                        <td class="px-6 py-4">{{ $product->stocks }}</td>
                        <td class="px-6 py-4 font-semibold text-red-600">{{ $product->insufficient_quantity }}</td>
                    </tr>
                @empty
                    <tr class="bg-white dark:bg-gray-800">
                        <td colspan="6" class="p-4 text-center text-gray-500">
                            No pending orders have insufficient stock.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        <h2 class="text-xl font-bold text-black mb-4">Low Stock Products</h2>
    </div>

    <div class=" shadow-lg mt-4 rounded-lg overflow-y-auto overflow-x-auto">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-center text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 sticky top-0 z-10">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Image
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Name
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Code
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Quantity
                    </th>               
                </tr>
            </thead>

            <tbody>
                @foreach ($lowStockProducts as $product)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-center">
                        <td class="w-44 p-4">
                            <img src="{{ asset('storage/' . $product->image) }}" class="h-16 w-16 rounded-lg object-cover justify-center">
                        </td>
                        <td class="px-6 py-4">
                            {{ $product->name }}
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                            {{ $product->code }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $product->stocks }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
