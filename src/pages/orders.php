<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../../login.php');
    exit();
}

$title = "Manage Orders | Admin";
$page_title = "Manage Orders";

include '../components/header.php';
include '../components/sidebar.php';
include '../components/topbar.php';
?>

<div class="content p-4 sm:p-6 md:p-8">

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-8 md:mb-12">
        <div>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#2B1A12]"><?php echo $page_title; ?></h2>
            <p class="text-base sm:text-lg text-[#6F4E37] mt-1">View and process customer orders.</p>
        </div>

        <button id="export-btn" class="inline-flex items-center justify-center gap-0 sm:gap-2 rounded-full bg-[#4a3223] w-12 h-12 sm:w-auto sm:h-auto sm:px-6 sm:py-3 text-sm font-medium text-[#FAF3E0] transition-colors duration-300 hover:bg-[#2B1A12] focus:outline-none focus:ring-2 focus:ring-[#C9964C] focus:ring-offset-2 shadow-lg">
            <i class="fa-solid fa-file-export text-lg sm:text-base"></i>
            <span class="hidden sm:inline">Export Orders</span>
        </button>
    </div>

    <div class="mt-12">
        <div class="rounded-3xl bg-white/90 p-8 shadow-lg ring-1 ring-[#D7A86E]/30 dark:bg-[#2B1A12]/90 dark:ring-[#6F4E37] transition-colors duration-300">
            <h3 class="text-xl font-semibold text-[#2B1A12] dark:text-[#FAF3E0] mb-6 border-b pb-3 border-gray-200 dark:border-[#6F4E37]">
                Recent Customer Orders
            </h3>

            <div class="overflow-x-auto">
                <table id="orders-table" class="min-w-full divide-y divide-gray-200 dark:divide-[#6F4E37]">
                    <thead class="bg-gray-50 dark:bg-[#1A0F0B]">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider">
                                Booking ID
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider">
                                Customer
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider">
                                Date
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider">
                                Total
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider">
                                Status
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider">
                                Special Request
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-[#6F4E37]">

                        <?php
                        // Data from your top block
                        $recent_orders = [
                            [
                                'id' => '#C1001',
                                'customer' => 'Juan dela Cruz',
                                'date' => 'Nov 17, 2025',
                                'total' => '₱270.00',
                                'status' => 'Pending',
                                'special_request' => 'Please provide extra hot sauce. No onions.',
                            ],
                            [
                                'id' => '#C1002',
                                'customer' => 'Maria Clara',
                                'date' => 'Nov 16, 2025',
                                'total' => '₱160.00',
                                'status' => 'Completed',
                                'special_request' => 'N/A',
                            ],
                            [
                                'id' => '#C1003',
                                'customer' => 'Pedro Penduko',
                                'date' => 'Nov 16, 2025',
                                'total' => '₱85.00',
                                'status' => 'Cancelled',
                                'special_request' => 'Allergic to peanuts.',
                            ],
                        ];

                        foreach ($recent_orders as $order) {
                            // Determine status badge color using the template's color scheme
                            $status_color = match ($order['status']) {
                                'Pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                                'Completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                'Cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
                                default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                            };
                        ?>

                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-[#2B1A12] dark:text-[#FAF3E0]">
                                    <?php echo $order['id']; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6F4E37] dark:text-[#A0826D]">
                                    <?php echo $order['customer']; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6F4E37] dark:text-[#A0826D]">
                                    <?php echo $order['date']; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#2B1A12] dark:text-[#FAF3E0] font-semibold">
                                    <?php echo $order['total']; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $status_color; ?>">
                                        <?php echo $order['status']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6F4E37] dark:text-[#A0826D] max-w-xs truncate" title="<?php echo htmlspecialchars($order['special_request']); ?>">
                                    <?php echo htmlspecialchars($order['special_request']); ?>
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Removed all modal-related variables
        const exportButton = document.getElementById('export-btn'); // Get the export button
        const ordersTable = document.getElementById('orders-table'); // Get the table (ID is now on the table)

        // --- Removed all MODAL FUNCTIONALITY ---


        // --- EXPORT FUNCTIONALITY ---

        const exportTableToCSV = (table, filename) => {
            let csv = [];
            // Get all rows from the table body, including the header row at index 0
            const rows = table.querySelectorAll('tr');

            // 1. Get Headers
            const headerRow = rows[0];
            const headerCells = headerRow.querySelectorAll('th');
            let header = [];

            // Loop through all header cells (no longer subtracting 1)
            for (let i = 0; i < headerCells.length; i++) {
                header.push('"' + headerCells[i].textContent.trim().replace(/"/g, '""') + '"'); // Quote all headers
            }
            csv.push(header.join(','));

            // 2. Get Data Rows
            // Start at index 1 to skip the header row
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const cols = row.querySelectorAll('td');
                let rowData = [];

                // Loop through all data cells (no longer subtracting 1)
                for (let j = 0; j < cols.length; j++) {
                    let data = cols[j].textContent.trim();

                    // Handle Status (extract text content from the inner span)
                    if (j === 4) { // Status column index
                        data = cols[j].querySelector('span') ? cols[j].querySelector('span').textContent.trim() : data;
                    }

                    // Always quote data to handle commas, newlines, etc.
                    data = data.replace(/"/g, '""'); // Escape double quotes
                    data = `"${data}"`;

                    rowData.push(data);
                }
                csv.push(rowData.join(','));
            }

            // 3. Download CSV
            const csvFile = new Blob(["\ufeff", csv.join('\n')], {
                type: 'text/csv;charset=utf-8;'
            });
            const downloadLink = document.createElement('a');

            downloadLink.download = filename;
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = 'none';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        }

        // Attach event listener to the Export button
        exportButton.addEventListener('click', () => {
            if (ordersTable) { // Check if table exists
                // Use the table element and a dynamic filename
                exportTableToCSV(ordersTable, `orders_export_${new Date().toISOString().slice(0, 10)}.csv`);
            } else {
                console.error('Export Error: Table with ID "orders-table" not found.');
            }
        });

    });
</script>

<?php include '../components/footer.php'; ?>