<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Summary Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Total Products -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center">
                    <div class="text-gray-500 font-medium">Total Products</div>
                    <div class="text-4xl font-bold text-gray-800 mt-2">{{ $totalProducts }}</div>
                </div>

                <!-- Total Stock -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center">
                    <div class="text-gray-500 font-medium">Total Items in Stock</div>
                    <div class="text-4xl font-bold text-blue-600 mt-2">{{ $totalStock }}</div>
                </div>

                <!-- Low Stock Alert -->
                @if($lowStockProducts->count() > 0)
                <div class="bg-red-50 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500 flex flex-col items-center justify-center">
                    <div class="text-red-600 font-medium">Low Stock Alerts</div>
                    <div class="text-4xl font-bold text-red-700 mt-2">{{ $lowStockProducts->count() }}</div>
                    <p class="text-xs text-red-500 mt-1">Products below 10 units</p>
                </div>
                @else
                <div class="bg-green-50 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500 flex flex-col items-center justify-center">
                    <div class="text-green-600 font-medium">Stock Levels Healthy</div>
                    <div class="text-4xl font-bold text-green-700 mt-2">OK</div>
                </div>
                @endif
            </div>

            <!-- Charts Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Stock by Category -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Stock Distribution by Category</h3>
                    <div class="relative h-64 w-full">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>

                <!-- Transaction Trends -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Recent Transactions (7 Days)</h3>
                    <div class="relative h-64 w-full">
                        <canvas id="transactionChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Low Stock Table (Optional) -->
            @if($lowStockProducts->count() > 0)
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Low Stock Warning</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Stock</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($lowStockProducts as $product)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $product->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $product->sku }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-red-600 font-bold">{{ $product->stock }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('stock.index') }}" class="text-indigo-600 hover:text-indigo-900">Restock</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data from Controller
            const categoryData = @json($stockByCategory);
            const transactionData = @json($recentTransactions);

            // 1. Category Chart (Doughnut)
            const ctxCat = document.getElementById('categoryChart').getContext('2d');
            
            // Generate random colors if needed or fixed palette
            const colors = [
                '#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', 
                '#EC4899', '#3B82F6', '#6366F1', '#14B8A6'
            ];

            new Chart(ctxCat, {
                type: 'doughnut',
                data: {
                    labels: categoryData.map(item => item.category),
                    datasets: [{
                        data: categoryData.map(item => item.total_stock),
                        backgroundColor: colors.slice(0, categoryData.length),
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'right' }
                    }
                }
            });

            // 2. Transaction Chart (Bar)
            const ctxTrans = document.getElementById('transactionChart').getContext('2d');
            
            // Process dates
            const rawDates = transactionData.map(d => d.date);
            const uniqueDates = [...new Set(rawDates)].sort();

            const dataIn = uniqueDates.map(date => {
                const entry = transactionData.find(d => d.date === date && d.type === 'in');
                return entry ? parseInt(entry.total) : 0;
            });
            
            const dataOut = uniqueDates.map(date => {
                const entry = transactionData.find(d => d.date === date && d.type === 'out');
                return entry ? parseInt(entry.total) : 0;
            });

            new Chart(ctxTrans, {
                type: 'bar',
                data: {
                    labels: uniqueDates,
                    datasets: [
                        {
                            label: 'Stock In',
                            data: dataIn,
                            backgroundColor: '#10B981',
                            borderRadius: 4
                        },
                        {
                            label: 'Stock Out',
                            data: dataOut,
                            backgroundColor: '#EF4444',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { borderDash: [2, 4] }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
