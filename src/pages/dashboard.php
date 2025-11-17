<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../../login.php');
    exit();
}

// --- Dashboard Data Fetching (Simulation) ---
// Simulating data
$total_users = 1485;
$total_orders = 320;
$total_sales = 89450.75;
$pending_orders = 12;

// Simulated recent orders
$recent_orders = [
    ['id' => 10542, 'customer_name' => 'John Doe', 'total' => 125.50, 'status' => 'Completed'],
    ['id' => 10541, 'customer_name' => 'Jane Smith', 'total' => 89.99, 'status' => 'Pending'],
    ['id' => 10540, 'customer_name' => 'Mike Johnson', 'total' => 240.00, 'status' => 'Completed'],
    ['id' => 10539, 'customer_name' => 'Sarah Lee', 'total' => 45.20, 'status' => 'Shipped'],
];
// --- End Data Fetching ---


$title = "Dashboard | Admin";
$page_title = "Analytics Overview";

include '../components/header.php'; // Includes <head> and opening <body>
include '../components/sidebar.php';
?>

<div class="flex-1 overflow-x-hidden overflow-y-auto">
    <?php include '../components/topbar.php'; ?>

    <!-- <main class="p-6 lg:p-12"> <-- This extra main tag was removed -->
    <!-- --- Animation Styles --- -->
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Base animation class */
        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
            /* Start hidden */
        }

        /* Staggered delay helpers */
        .delay-0 {
            animation-delay: 0s;
        }

        .delay-100 {
            animation-delay: 0.1s;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }

        .delay-400 {
            animation-delay: 0.4s;
        }

        .delay-500 {
            animation-delay: 0.5s;
        }

        .delay-600 {
            animation-delay: 0.6s;
        }

        .delay-700 {
            animation-delay: 0.7s;
        }
    </style>
    <!-- --- End Animation Styles --- -->

    <!-- Changed padding to be consistent p-8 -->
    <main class="p-8">
        <!-- Added animation class 'animate-fadeInUp' and 'delay-0' -->
        <div class="flex justify-between items-center mb-12 animate-fadeInUp delay-0">
            <div>
                <h2 class="text-4xl font-bold text-[#2B1A12]"><?php echo $page_title; ?></h2>
                <!-- Updated text color to match theme -->
                <p class="text-lg text-[#6F4E37] mt-1">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>!</p>
            </div>
        </div>

        <!-- Updated Stats Cards to match theme -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12 ">

            <!-- Card 1: Total Sales -->
            <!-- Added animation class 'animate-fadeInUp' and 'delay-100' -->
            <div class="flex items-start gap-4 rounded-3xl bg-white/90 p-6 shadow-lg ring-1 ring-[#D7A86E]/30 animate-fadeInUp delay-100">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#D7A86E]/20">
                    <i class="fa-solid fa-peso-sign text-3xl text-[#6F4E37]"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-[#6F4E37] uppercase">Total Sales</p>
                    <p class="text-3xl font-bold text-[#2B1A12]">₱<?php echo number_format($total_sales, 2); ?></p>
                </div>
            </div>

            <!-- Card 2: Total Orders -->
            <!-- Added animation class 'animate-fadeInUp' and 'delay-200' -->
            <div class="flex items-start gap-4 rounded-3xl bg-white/90 p-6 shadow-lg ring-1 ring-[#D7A86E]/30 animate-fadeInUp delay-200">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#D7A86E]/20">
                    <i class="fa-solid fa-shopping-cart text-3xl text-[#6F4E37]"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-[#6F4E37] uppercase">Total Orders</p>
                    <p class="text-3xl font-bold text-[#2B1A12]"><?php echo number_format($total_orders); ?></p>
                </div>
            </div>

            <!-- Card 3: Total Users -->
            <!-- Added animation class 'animate-fadeInUp' and 'delay-300' -->
            <div class="flex items-start gap-4 rounded-3xl bg-white/90 p-6 shadow-lg ring-1 ring-[#D7A86E]/30 animate-fadeInUp delay-300">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#D7A86E]/20">
                    <i class="fa-solid fa-users text-3xl text-[#6F4E37]"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-[#6F4E37] uppercase">Total Users</p>
                    <p class="text-3xl font-bold text-[#2B1A12]"><?php echo number_format($total_users); ?></p>
                </div>
            </div>

            <!-- Card 4: Pending Orders -->
            <!-- Added animation class 'animate-fadeInUp' and 'delay-400' -->
            <div class="flex items-start gap-4 rounded-3xl bg-white/90 p-6 shadow-lg ring-1 ring-[#D7A86E]/30 animate-fadeInUp delay-400">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#D7A86E]/20">
                    <i class="fa-solid fa-clock text-3xl text-[#6F4E37]"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-[#6F4E37] uppercase">Pending Orders</p>
                    <p class="text-3xl font-bold text-[#2B1A12]"><?php echo number_format($pending_orders); ?></p>
                </div>
            </div>
        </div>

        <!-- Updated Chart Containers to match theme -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-12">

            <!-- Sales Overview Chart -->
            <!-- Added animation class 'animate-fadeInUp' and 'delay-500' -->
            <div class="lg:col-span-2 rounded-3xl bg-white/90 p-6 shadow-lg ring-1 ring-[#D7A86E]/30 animate-fadeInUp delay-500">
                <h3 class="text-xl font-semibold text-[#2B1A12] mb-4">Sales Overview (Last 6 Months)</h3>
                <div class="h-80 relative">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <!-- Order Status Chart -->
            <!-- Added animation class 'animate-fadeInUp' and 'delay-600' -->
            <div class="rounded-3xl bg-white/90 p-6 shadow-lg ring-1 ring-[#D7A86E]/30 animate-fadeInUp delay-600">
                <h3 class="text-xl font-semibold text-[#2B1A12] mb-4">Order Status</h3>
                <div class="h-80 relative">
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>

        </div>

        <!-- Updated Recent Orders Table to match theme -->
        <!-- Added animation class 'animate-fadeInUp' and 'delay-700' -->
        <div class="rounded-3xl bg-white/90 p-6 shadow-lg ring-1 ring-[#D7A86E]/30 animate-fadeInUp delay-700">
            <h3 class="text-xl font-semibold text-[#2B1A12] mb-4">Recent Orders</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <!-- Updated table header to match theme -->
                    <thead class="border-b border-b-[#D7A86E]/30">
                        <tr>
                            <th class="p-4 text-left text-sm font-semibold text-[#2B1A12] tracking-wider">Order ID</th>
                            <th class="p-4 text-left text-sm font-semibold text-[#2B1A12] tracking-wider">Customer</th>
                            <th class="p-4 text-left text-sm font-semibold text-[#2B1A12] tracking-wider">Total</th>
                            <th class="p-4 text-left text-sm font-semibold text-[#2B1A12] tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($recent_orders)): ?>
                            <tr>
                                <td colspan="4" class="p-4 text-center text-gray-500">No recent orders found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recent_orders as $order): ?>
                                <tr class="hover:bg-gray-50/50">
                                    <td class="p-4 text-sm text-[#6F4E37] font-medium">#<?php echo htmlspecialchars($order['id']); ?></td>
                                    <td class="p-4 text-sm text-[#2B1A12] font-medium"><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td class="p-4 text-sm text-[#2B1A12] font-medium">₱<?php echo number_format($order['total'], 2); ?></td>
                                    <td class="p-4">
                                        <?php
                                        $status_color = 'bg-gray-100 text-gray-800'; // Default
                                        if ($order['status'] === 'Completed') {
                                            $status_color = 'bg-green-100 text-green-800';
                                        } elseif ($order['status'] === 'Pending') {
                                            $status_color = 'bg-yellow-100 text-yellow-800';
                                        } elseif ($order['status'] === 'Shipped') {
                                            $status_color = 'bg-blue-100 text-blue-800';
                                        }
                                        ?>
                                        <span class="<?php echo $status_color; ?> px-3 py-1 rounded-full text-xs font-medium">
                                            <?php echo htmlspecialchars($order['status']); ?>
                                        </span>
                                    </td>
                                </tr> <!-- <-- Removed stray 'D' from here -->
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // --- Sales Chart (Line) ---
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'], // Simulated Labels
                datasets: [{
                    label: 'Sales (₱)',
                    data: [12000, 19000, 15000, 21000, 18000, 24000], // Simulated Data

                    // --- 🎨 REVERTED COLORS ---
                    borderColor: '#3B82F6', // Blue line color
                    backgroundColor: 'rgba(59, 130, 246, 0.1)', // Light blue fill
                    pointBackgroundColor: '#3B82F6', // Blue dots
                    pointBorderColor: '#FFFFFF', // White border on dots
                    pointHoverBackgroundColor: '#FFFFFF', // White dot on hover
                    pointHoverBorderColor: '#3B82F6', // Blue border on hover
                    // --- End of reverted colors ---

                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                // --- Added Chart.js animation ---
                animation: {
                    duration: 1000, // Animation duration in milliseconds
                    easing: 'easeInOutQuad' // Easing function for a smooth effect
                },
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        ticks: {
                            callback: function(value) {
                                return '₱' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // --- Order Status Chart (Pie) ---
        const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
        new Chart(orderStatusCtx, {
            type: 'pie',
            data: {
                labels: ['Completed', 'Pending', 'Shipped', 'Cancelled'],
                datasets: [{
                    label: 'Order Status',
                    data: [320, 12, 45, 8], // Simulated Data
                    // --- 🎨 REVERTED COLORS ---
                    backgroundColor: [
                        '#10B981', // Green
                        '#F59E0B', // Yellow
                        '#3B82F6', // Blue
                        '#EF4444' // Red
                    ],
                }]
            },
            options: {
                // --- Added Chart.js animation ---
                animation: {
                    duration: 1000,
                    easing: 'easeInOutQuad'
                },
                responsive: true,
                maintainAspectRatio: false
            }
        });

    });
</script>

<?php include '../components/footer.php'; // Includes closing </body> and </html> 
?>