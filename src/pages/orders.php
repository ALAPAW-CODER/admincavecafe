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

<!-- Main Content Area -->
<!-- Added responsive padding: p-4 for small, p-8 for medium and up -->
<div class="content p-4 sm:p-6 md:p-8">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-8 md:mb-12">
        <div>
            <!-- Responsive font size for heading -->
            <h2 class="text-3xl sm:text-4xl font-bold text-[#2B1A12]"><?php echo $page_title; ?></h2>
            <!-- Responsive font size for description -->
            <p class="text-base sm:text-lg text-[#6F4E37] mt-1">View and process customer orders.</p>
        </div>

        <!-- Export Button (Added ID and corrected class attribute) -->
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
                <table class="min-w-full divide-y divide-gray-200 dark:divide-[#6F4E37]">
                    <thead class="bg-gray-50 dark:bg-[#1A0F0B]">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider">
                                Order ID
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
                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only">View</span>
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
                                // Special Request data is omitted in this UI since it's an overview
                            ],
                            [
                                'id' => '#C1002',
                                'customer' => 'Maria Clara',
                                'date' => 'Nov 16, 2025',
                                'total' => '₱160.00',
                                'status' => 'Completed'
                            ],
                            [
                                'id' => '#C1003',
                                'customer' => 'Pedro Penduko',
                                'date' => 'Nov 16, 2025',
                                'total' => '₱85.00',
                                'status' => 'Cancelled'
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

<!-- Order Detail Modal -->
<!-- This div is the overlay, hidden by default -->
<div id="order-detail-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-50 transition-opacity duration-300" aria-modal="true" role="dialog" aria-labelledby="modal-title">

    <!-- Modal Content -->
    <div class="bg-white rounded-xl shadow-2xl p-6 w-11/12 max-w-lg mx-auto transform transition-all duration-300 scale-95 opacity-0" id="modal-content">

        <!-- Modal Header -->
        <div class="flex justify-between items-start pb-3 border-b border-gray-200">
            <h3 id="modal-title" class="text-xl font-bold text-[#2B1A12]">Order Details</h3>
            <!-- Close Button -->
            <button class="close-modal-btn text-gray-400 hover:text-[#2B1A12] transition-colors duration-200">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="py-4">
            <p class="text-lg text-[#6F4E37]">You are currently viewing order:</p>
            <p class="text-3xl font-extrabold text-[#4a3223] mt-2" id="modal-order-id">#CXXXX</p>
            <p class="text-sm text-gray-500 mt-4">
                In a production environment, this modal would load the complete order details (items, shipping, payment info) dynamically using the ID shown above.
            </p>
        </div>

        <!-- Modal Footer -->
        <div class="pt-3 border-t border-gray-200 flex justify-end gap-3">
            <button class="close-modal-btn rounded-full bg-gray-200 px-5 py-2 text-sm font-medium text-[#2B1A12] transition-colors hover:bg-gray-300">
                Close
            </button>
            <button class="rounded-full bg-[#C9964C] px-5 py-2 text-sm font-medium text-white transition-colors hover:bg-[#D7A86E]">
                Process Order
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('order-detail-modal');
        const modalContent = document.getElementById('modal-content');
        const orderIdDisplay = document.getElementById('modal-order-id');
        const viewButtons = document.querySelectorAll('.view-order-btn');
        const closeButtons = document.querySelectorAll('.close-modal-btn');
        const exportButton = document.getElementById('export-btn'); // Get the export button
        const ordersTable = document.getElementById('orders-table'); // Get the table

        // --- MODAL FUNCTIONALITY ---

        // Function to open the modal
        const openModal = (orderId) => {
            orderIdDisplay.textContent = orderId;
            modal.classList.remove('hidden');
            // Trigger animation
            setTimeout(() => {
                modal.classList.add('opacity-100');
                modalContent.classList.remove('scale-95', 'opacity-0');
            }, 10);
        };

        // Function to close the modal
        const closeModal = () => {
            // Reverse animation
            modalContent.classList.add('scale-95', 'opacity-0');
            modal.classList.remove('opacity-100');

            // Hide modal after animation completes
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        };

        // Add event listeners to all view buttons
        viewButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const orderId = button.getAttribute('data-order-id');
                openModal(orderId);
            });
        });

        // Add event listeners to all close buttons
        closeButtons.forEach(button => {
            button.addEventListener('click', closeModal);
        });

        // Close modal when clicking outside of it
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Close modal on Escape key press
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });


        // --- EXPORT FUNCTIONALITY ---

        const exportTableToCSV = (table, filename) => {
            let csv = [];
            // Get all rows from the table body, including the header row at index 0
            const rows = table.querySelectorAll('tr');

            // 1. Get Headers (excluding the last column, which is 'Actions')
            const headerRow = rows[0];
            const headerCells = headerRow.querySelectorAll('th');
            let header = [];

            // Loop through all but the last header cell
            for (let i = 0; i < headerCells.length - 1; i++) {
                header.push(headerCells[i].textContent.trim());
            }
            csv.push(header.join(','));

            // 2. Get Data Rows
            // Start at index 1 to skip the header row
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const cols = row.querySelectorAll('td');
                let rowData = [];

                // Loop through all but the last data cell (Actions column)
                for (let j = 0; j < cols.length - 1; j++) {
                    let data = cols[j].textContent.trim();

                    // Handle Status (extract text content from the inner span)
                    if (j === 4) { // Status column index
                        data = cols[j].querySelector('span') ? cols[j].querySelector('span').textContent.trim() : data;
                    }

                    // Handle Special Requests (j === 5) to quote text
                    if (j === 5) {
                        // Replace double quotes with two double quotes for CSV escaping
                        data = data.replace(/"/g, '""');
                        // Enclose field in double quotes if it contains commas or newlines
                        if (data.includes(',') || data.includes('\n')) {
                            data = `"${data}"`;
                        }
                    }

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
            // Use the table element and a dynamic filename
            exportTableToCSV(ordersTable, `orders_export_${new Date().toISOString().slice(0, 10)}.csv`);
        });

    });
</script>

<?php include '../components/footer.php'; ?>