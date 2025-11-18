    <?php
    session_start();

    // Redirect to login if not authenticated
    if (!isset($_SESSION['admin_logged_in'])) {
        header('Location: ../../login.php');
        exit();
    }

    $title = "Dashboard | Admin";
    $page_title = "Manage Customers";

    // Note: Assuming these components exist and are correctly linked
    include '../components/header.php'; // Should include <head>, Tailwind, FontAwesome
    include '../components/sidebar.php';
    include '../components/topbar.php';
    ?>

    <div class="content p-8">

        <div class="mt-12">
            <div class="rounded-3xl bg-white/90 p-8 shadow-lg ring-1 ring-[#D7A86E]/30 dark:bg-[#2B1A12]/90 dark:ring-[#6F4E37] transition-colors duration-300">
                <h3 class="text-xl font-semibold text-[#2B1A12] dark:text-[#FAF3E0] mb-6 border-b pb-3 border-gray-200 dark:border-[#6F4E37]">
                    Recent Customer Orders
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-[#6F4E37]">
                        <thead class="bg-gray-50 dark:bg-[#1A0F0B]">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider">
                                    Booking ID
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider">
                                    Customer
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider">
                                    Total
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">View</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-[#6F4E37]">

                            <?php
                            // --- PHP Logic for Fetching Orders goes here ---

                            // ⚠️ TEMPORARY MOCK DATA (Replace with database query)
                            $recent_orders = [
                                ['id' => '00124', 'customer' => 'Maria S. Clara', 'total' => '₱450.00', 'status' => 'Pending'],
                                ['id' => '00123', 'customer' => 'Juan Dela Cruz', 'total' => '₱820.00', 'status' => 'Shipped'],
                                ['id' => '00122', 'customer' => 'Sisa Reyes', 'total' => '₱250.00', 'status' => 'Delivered'],
                            ];

                            foreach ($recent_orders as $order) {
                                // Determine status badge color
                                $status_color = match ($order['status']) {
                                    'Pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                                    'Shipped' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                                    'Delivered' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                    default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                };
                            ?>

                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-[#2B1A12] dark:text-[#FAF3E0]">
                                        #<?php echo $order['id']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6F4E37] dark:text-[#A0826D]">
                                        <?php echo $order['customer']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-[#2B1A12] dark:text-[#FAF3E0] font-semibold">
                                        <?php echo $order['total']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $status_color; ?>">
                                            <?php echo $order['status']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="order_details.php?id=<?php echo $order['id']; ?>" class="text-[#C9964C] hover:text-[#8B6F47] dark:text-[#D4A574] dark:hover:text-[#F5E6D3]">
                                            View Details
                                        </a>
                                    </td>
                                </tr>

                            <?php } ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <?php
    // Assuming footer.php closes the main layout wrapper, </body>, and </html>
    include '../components/footer.php';
    ?>