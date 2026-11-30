<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Livewire\Component;
use App\Models\OrderItem;

class ViewDashboard extends Component
{
    public $orderStats = [];
    public $salesStats = [];
    public $productStats = [];
    public $dailyStats = [];
    public $rankedUsers = [];
    public $pieChart = [];
    public $chartData = [];
    public $barChart = [];
    public $barChartData = [];
    public $lowStockProducts = [];
    public $assignedProductIds;
    public $priorityStockProducts;
    public $incentiveStatus = 'all';
    public $incentiveFromDate;
    public $incentiveToDate;
    public $weeklyIncentiveChartData = ['labels' => [], 'values' => [], 'period' => 'Weekly'];
    public $totalIncentiveAmount = 0;

    public function mount()
    {
        $user = auth()->user();
        $this->incentiveFromDate = Carbon::now()
            ->startOfWeek(Carbon::SUNDAY)
            ->subWeeks(11)
            ->toDateString();
        $this->incentiveToDate = Carbon::now()
            ->endOfWeek(Carbon::SATURDAY)
            ->toDateString();

        $ordersQuery = Order::query();

        if ($user->role === 'osr' || $user->role === 'affiliate') {
            $ordersQuery->where('user_id', $user->id);
        }

        $this->orderStats = [
            'newOrders' => (clone $ordersQuery)->where('status', 'pending')->count(),
            'onProductionOrders' => (clone $ordersQuery)->where('status', 'on_prod')->count(),
            'createdOrders' => (clone $ordersQuery)->where('status', 'created')->count(),
            'readytoshipOrders' => (clone $ordersQuery)->where('status', 'ready_to_ship')->count(),
            'shippedOrders' => (clone $ordersQuery)->where('status', 'shipped')->count(),
            'deliveredOrders' => (clone $ordersQuery)->where('status', 'delivered')->count(),
            'cancelledOrders' => (clone $ordersQuery)->where('status', 'canceled')->count(),
            'returnedOrders' => (clone $ordersQuery)->where('status', 'returned')->count(),
            'reprocessOrders' => (clone $ordersQuery)->where('status', 'reprocess')->count(),
            'totalSales' => (clone $ordersQuery)->where('status', 'delivered')->sum('total_from_items'),
        ];

        $this->salesStats = [
            'dailySales' => (clone $ordersQuery)->where('status', 'delivered')->whereDate('date_received', Carbon::today())->sum('total_from_items'),
            'weeklySales' => (clone $ordersQuery)->where('status', 'delivered')->whereBetween('date_received', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('total_from_items'),
            'monthlySales' => (clone $ordersQuery)->where('status', 'delivered')->whereMonth('date_received', Carbon::now()->month)->sum('total_from_items'),
        ];

        $orderItemsQuery = OrderItem::query();

        if ($user->role === 'osr' || $user->role === 'affiliate') {
            $orderItemsQuery->whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });
        }

        $this->productStats = [
            'dailyProductsOut' => (clone $orderItemsQuery)->whereHas('order', function ($query) {
                $query->whereIn('status', ['shipped', 'delivered']) // Check for either shipped or delivered status
                      ->whereDate('order_ship_date', Carbon::today()); // Apply date_received filter on orders table
            })->sum('quantity'),
            'weeklyProductsOut' => (clone $orderItemsQuery)->whereHas('order', function ($query) {
                $query->whereIn('status', ['shipped', 'delivered']) // Check for either shipped or delivered status
                      ->whereBetween('order_ship_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]); // Apply date_received filter on orders table
            })->sum('quantity'),
            'monthlyProductsOut' => (clone $orderItemsQuery)->whereHas('order', function ($query) {
                $query->whereIn('status', ['shipped', 'delivered']) // Check for either shipped or delivered status
                      ->whereMonth('order_ship_date', Carbon::now()->month); // Apply date_received filter on orders table
            })->sum('quantity'),
        ];
        
        $this->dailyStats = [
            'dailyOrders' => (clone $ordersQuery)
                ->whereDate('created_at', Carbon::today())
                ->count(),
        
            'dailyOrderQuantity' => (clone $orderItemsQuery)
                ->whereHas('order', function ($query) {
                    $query->whereDate('created_at', Carbon::today());
                })
                ->sum('quantity'),
        
            'totalOrderAmount' => (clone $ordersQuery)
                ->whereDate('created_at', Carbon::today())
                ->sum('total_from_items'),
        ];
        
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        $this->rankedUsers = User::whereIn('role', ['osr', 'affiliate'])
            ->withSum([
                // Calculate the sum of delivered items
                'orderItems as delivered_quantity' => function ($query) use ($currentMonth, $currentYear) {
                    $query->where('status', 'delivered')
                        ->whereMonth('date_received', $currentMonth)
                        ->whereYear('date_received', $currentYear);
                },
                // Calculate the sum of shipped items
                'orderItems as shipped_quantity' => function ($query) use ($currentMonth, $currentYear) {
                    $query->where('status', 'shipped')
                        ->whereMonth('order_ship_date', $currentMonth)
                        ->whereYear('order_ship_date', $currentYear);
                }
            ], 'quantity')
            ->orderByDesc('delivered_quantity')
            ->get();

        $this->pieChart = Order::select('orders.page') // Specify the table for `page`
            ->selectRaw('SUM(order_items.quantity) as order_items_sum_quantity')
            ->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id')
            ->whereNotNull('orders.page') // Exclude null values for page
            ->where('orders.status', 'delivered') // Add condition for delivered status
            ->whereMonth('orders.created_at', Carbon::now()->month) // Specify `orders.created_at`
            ->whereYear('orders.created_at', Carbon::now()->year) // Specify `orders.created_at`
            ->groupBy('orders.page') // Specify `orders.page`
            ->get();

        $chartData = $this->pieChart->map(function ($item) {
            $label = $item->page;
            if ($label === 'G7 Global Corporate Giveaways') {
            $label = 'G7Global Corporate Giveaway Supplier (James)';
            } elseif ($label === 'Customized Watch Co.') {
            $label = 'Customized Watch Co. (Armella & Dhenelyn)';
            } elseif ($label === 'Customized Watch Premium') {
            $label = 'Customized Watch Premium (Geo)';
            } elseif ($label === 'Premium Corporate Wristwatch Supplier') {
            $label = 'Premium Corporate Wristwatch Supplier (Sheana & Eula)';
            } elseif ($label === 'Personalized Gift Wristwatch') {
            $label = 'Personalized Gift Wristwatch Supplier (Jerico)';
            } elseif ($label === 'Personalized Watch Supplier') {
            $label = 'Personalized Watch Supplier (Jeremy & Annalyn)';
            } elseif ($label === 'WatchBoss') {
            $label = 'WatchBoss (Admin)';
            } elseif ($label === 'F8Watch') {
            $label = 'F8watch (Admin)';
            }

            // Add more conditions as needed
            return [
            'label' => $label,
            'value' => $item->order_items_sum_quantity,
            ];
        });
        $this->chartData = $chartData; 

        $this->barChart = Order::select('orders.page') // Specify the table for `page`
            ->selectRaw('SUM(order_items.quantity) as total_froms_items_sum')
            ->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id')
            ->whereNotNull('orders.page') // Exclude null values for page
            ->where('orders.status', 'delivered') // Add condition for delivered status
            ->whereMonth('orders.created_at', Carbon::now()->month) // Specify `orders.created_at`
            ->whereYear('orders.created_at', Carbon::now()->year) // Specify `orders.created_at`
            ->groupBy('orders.page') // Specify `orders.page`
            ->get();


        $barChartData = $this->barChart->map(function ($item) {
            return [
                'label' => $item->page,
                'value' => $item->total_froms_items_sum,
            ];
        });

        $this->barChartData = $barChartData;


        if ($user->role === 'affiliate') {
            $assignedProductIds = $user->products->pluck('id')->toArray();
            $this->lowStockProducts = Product::whereIn('id', $assignedProductIds)
                ->where('stocks', '<', 30)
                ->orderBy('stocks', 'asc')
                ->get();
        } else {
            $this->lowStockProducts = Product::where('stocks', '<', 30)
                ->orderBy('stocks', 'asc')
                ->get();
        }

        $priorityStockQuery = Product::query()
            ->join('order_items', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'pending');

        if ($user->role === 'osr' || $user->role === 'affiliate') {
            $priorityStockQuery->where('orders.user_id', $user->id);
        }

        $this->priorityStockProducts = $priorityStockQuery
            ->select('products.id', 'products.name', 'products.code', 'products.image', 'products.stocks')
            ->selectRaw('SUM(order_items.quantity) AS pending_quantity')
            ->selectRaw('SUM(order_items.quantity) - products.stocks AS insufficient_quantity')
            ->groupBy('products.id', 'products.name', 'products.code', 'products.image', 'products.stocks')
            ->havingRaw('SUM(order_items.quantity) > products.stocks')
            ->orderByDesc('insufficient_quantity')
            ->get();

        if ($user->role === 'affiliate') {
            $this->loadWeeklyIncentiveChartData($user);
        }
    }

    public function updatedIncentiveStatus($status)
    {
        $validStatuses = [
            'all',
            'pending',
            'on_prod',
            'created',
            'ready_to_ship',
            'shipped',
            'delivered',
            'canceled',
            'returned',
            'reprocess',
        ];

        if (!in_array($status, $validStatuses, true)) {
            $this->incentiveStatus = 'all';
        }

        $this->refreshWeeklyIncentiveChart();
    }

    public function updatedIncentiveFromDate()
    {
        $this->refreshWeeklyIncentiveChart();
    }

    public function updatedIncentiveToDate()
    {
        $this->refreshWeeklyIncentiveChart();
    }

    private function refreshWeeklyIncentiveChart()
    {
        $this->validate([
            'incentiveFromDate' => 'required|date',
            'incentiveToDate' => 'required|date|after_or_equal:incentiveFromDate',
        ]);

        $user = auth()->user();

        if ($user->role === 'affiliate') {
            $this->loadWeeklyIncentiveChartData($user);
        }

        $this->dispatch(
            'weekly-incentive-chart-updated',
            labels: $this->weeklyIncentiveChartData['labels'],
            values: $this->weeklyIncentiveChartData['values'],
            period: $this->weeklyIncentiveChartData['period']
        );
    }

    private function loadWeeklyIncentiveChartData(User $user)
    {
        $startDate = Carbon::parse($this->incentiveFromDate)->startOfDay();
        $endDate = Carbon::parse($this->incentiveToDate)->startOfDay();
        $rangeStart = $startDate->copy();
        $rangeEnd = $endDate->copy()->endOfDay();
        $rangeDays = $startDate->diffInDays($endDate) + 1;
        $granularity = $rangeDays <= 31 ? 'daily' : ($rangeDays > 365 ? 'monthly' : 'weekly');
        $periodLabel = ucfirst($granularity);
        $weeklyAmounts = [];
        $weekDates = [];

        if ($granularity === 'daily') {
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                $bucketKey = $date->toDateString();
                $weeklyAmounts[$bucketKey] = 0;
                $weekDates[$bucketKey] = $date->copy();
            }
        } elseif ($granularity === 'monthly') {
            for ($date = $startDate->copy()->startOfMonth(); $date->lte($endDate); $date->addMonth()) {
                $bucketKey = $date->format('Y-m');
                $weeklyAmounts[$bucketKey] = 0;
                $weekDates[$bucketKey] = $date->copy();
            }
        } else {
            for (
                $date = $startDate->copy()->endOfWeek(Carbon::SATURDAY);
                $date->lte($endDate->copy()->endOfWeek(Carbon::SATURDAY));
                $date->addWeek()
            ) {
                $bucketKey = $date->toDateString();
                $weeklyAmounts[$bucketKey] = 0;
                $weekDates[$bucketKey] = $date->copy();
            }
        }

        $ordersQuery = Order::with('orderItems')
            ->where('user_id', $user->id);

        $dateColumnByStatus = [
            'shipped' => 'order_ship_date',
            'delivered' => 'date_received',
            'returned' => 'order_returned_date',
        ];

        if ($this->incentiveStatus === 'all') {
            $ordersQuery->where(function ($query) use ($startDate, $endDate, $rangeStart, $rangeEnd) {
                $query->where(function ($query) use ($startDate, $endDate) {
                    $query->where('status', 'shipped')
                        ->whereBetween('order_ship_date', [$startDate->toDateString(), $endDate->toDateString()]);
                })->orWhere(function ($query) use ($rangeStart, $rangeEnd) {
                    $query->where('status', 'delivered')
                        ->whereBetween('date_received', [$rangeStart, $rangeEnd]);
                })->orWhere(function ($query) use ($startDate, $endDate) {
                    $query->where('status', 'returned')
                        ->whereBetween('order_returned_date', [$startDate->toDateString(), $endDate->toDateString()]);
                })->orWhere(function ($query) use ($rangeStart, $rangeEnd) {
                    $query->whereNotIn('status', ['shipped', 'delivered', 'returned'])
                        ->whereBetween('created_at', [$rangeStart, $rangeEnd]);
                });
            });
        } else {
            $dateColumn = $dateColumnByStatus[$this->incentiveStatus] ?? 'created_at';
            $range = in_array($dateColumn, ['order_ship_date', 'order_returned_date'], true)
                ? [$startDate->toDateString(), $endDate->toDateString()]
                : [$rangeStart, $rangeEnd];

            $ordersQuery->where('status', $this->incentiveStatus)
                ->whereBetween($dateColumn, $range);
        }

        $assignedProducts = $user->products()->get()->keyBy('id');

        foreach ($ordersQuery->get() as $order) {
            if ($order->status === 'shipped') {
                $incentiveDate = $order->order_ship_date;
            } elseif ($order->status === 'delivered') {
                $incentiveDate = $order->date_received;
            } elseif ($order->status === 'returned') {
                $incentiveDate = $order->order_returned_date;
            } else {
                $incentiveDate = $order->created_at;
            }

            $incentiveDate = Carbon::parse($incentiveDate);
            if ($granularity === 'daily') {
                $bucketKey = $incentiveDate->toDateString();
            } elseif ($granularity === 'monthly') {
                $bucketKey = $incentiveDate->format('Y-m');
            } else {
                $bucketKey = $incentiveDate->endOfWeek(Carbon::SATURDAY)->toDateString();
            }

            if ($order->status === 'returned') {
                $weeklyAmounts[$bucketKey] -= $order->orderItems->sum('quantity') * 15;
            } else {
                $weeklyAmounts[$bucketKey] += $order->orderItems->sum(function ($orderItem) use ($assignedProducts) {
                    $product = $assignedProducts->get($orderItem->product_id);
                    $wholesalePrice = $product ? (float) $product->pivot->price : 0;

                    return ((float) $orderItem->price - $wholesalePrice) * (int) $orderItem->quantity;
                });
            }
        }

        $this->weeklyIncentiveChartData = [
            'labels' => array_map(function ($date) use ($granularity) {
                return $granularity === 'monthly'
                    ? $date->format('M Y')
                    : $date->format('D, M j');
            }, array_values($weekDates)),
            'values' => array_map(function ($amount) {
                return round($amount, 2);
            }, array_values($weeklyAmounts)),
            'period' => $periodLabel,
        ];
        $this->totalIncentiveAmount = round(array_sum($weeklyAmounts), 2);
    }

    public function render()
    {
        return view('livewire.dashboard.view-dashboard', [
            'chartData' => $this->chartData,
            'barChartData' => $this->barChartData,
            'barChart' => $this->barChart,
            'dailyStats' => $this->dailyStats,
            'orderStats' => $this->orderStats,
            'salesStats' => $this->salesStats,
            'productStats' => $this->productStats,
            'rankedUsers' => $this->rankedUsers,
            'pieChart' => $this->pieChart,
            'lowStockProducts' => $this->lowStockProducts,
            'priorityStockProducts' => $this->priorityStockProducts,
            'weeklyIncentiveChartData' => $this->weeklyIncentiveChartData,
            'totalIncentiveAmount' => $this->totalIncentiveAmount,
        ]);
    }
}
