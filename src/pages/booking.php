<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../../login.php');
    exit();
}

$title = "Manage Bookings | Admin";
$page_title = "Manage Bookings";

include '../components/header.php';
include '../components/sidebar.php';
include '../components/topbar.php';
?>

<div class="content p-8">

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-6 mb-12">
        <div>
            <h2 class="text-4xl font-bold text-[#2B1A12]"><?php echo $page_title; ?></h2>
            <p class="text-lg text-[#6F4E37] mt-1">View, confirm, or cancel reservations.</p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex items-center gap-2">
                <label for="booking_type_filter" class="text-sm font-medium text-[#6F4E37] shrink-0">Filter by:</label>
                <select id="booking_type_filter" name="booking_type" class="w-full sm:w-auto rounded-full border-gray-300 shadow-sm focus:border-[#C9964C] focus:ring-[#C9964C]">
                    <option value="all">All Types</option>
                    <option value="event">Event</option>
                    <option value="study">Study</option>
                </select>
            </div>

            <button id="addBookingBtn" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#2B1A12] px-6 py-3 text-sm font-medium text-[#FAF3E0] transition-colors duration-300 hover:bg-[#4a3223] focus:outline-none focus:ring-2 focus:ring-[#C9964C] focus:ring-offset-2 shadow-lg">
                <i class="fa-solid fa-plus"></i>
                Add New Booking
            </button>
        </div>
    </div>

    <div class="mt-12">
        <div class="rounded-3xl bg-white/90 p-8 shadow-lg ring-1 ring-[#D7A86E]/30 dark:bg-[#2B1A12]/90 dark:ring-[#6F4E37] transition-colors duration-300">
            <h3 class="text-xl font-semibold text-[#2B1A12] dark:text-[#FAF3E0] mb-6 border-b pb-3 border-gray-200 dark:border-[#6F4E37]">
                Recent Customer Bookings
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-[#6F4E37]">
                    <thead class="bg-gray-50 dark:bg-[#1A0F0B]">
                        <tr>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider whitespace-nowrap">
                                Booking ID
                            </th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider whitespace-nowrap">
                                Customer Name
                            </th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider whitespace-nowrap">
                                Date
                            </th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider whitespace-nowrap">
                                Time In
                            </th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider whitespace-nowrap">
                                Time Out
                            </th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider whitespace-nowrap">
                                Type
                            </th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider whitespace-nowrap">
                                Status
                            </th>
                            <th scope="col" class="px-3 py-3 text-right text-xs font-medium text-[#6F4E37] dark:text-[#A0826D] uppercase tracking-wider whitespace-nowrap">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody id="bookingTableBody" class="divide-y divide-gray-200 dark:divide-[#6F4E37]">

                        <?php
                        // --- Booking Data ---
                        $recent_bookings = [
                            [
                                'id' => 101,
                                'name' => 'Juan P. dela Cruz',
                                'date' => 'Nov 20, 2025',
                                'time_in' => '2:00 PM',
                                'time_out' => '4:00 PM', // Separate column data
                                'type' => 'Event',
                                'status' => 'Pending',
                                'actions' => 'PendingActions'
                            ],
                            [
                                'id' => 102,
                                'name' => 'Maria S. Clara',
                                'date' => 'Nov 21, 2025',
                                'time_in' => '1:00 PM',
                                'time_out' => '3:00 PM', // Separate column data
                                'type' => 'Study',
                                'status' => 'Confirmed',
                                'actions' => 'ConfirmedActions'
                            ],
                            [
                                'id' => 103,
                                'name' => 'Pedro A. Penduko',
                                'date' => 'Nov 22, 2025',
                                'time_in' => '5:00 PM',
                                'time_out' => '7:00 PM', // Separate column data
                                'type' => 'Event',
                                'status' => 'Cancelled',
                                'actions' => 'CancelledActions'
                            ],
                        ];

                        foreach ($recent_bookings as $booking) {
                            // Determine status badge color
                            $status_color = match ($booking['status']) {
                                'Pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                                'Confirmed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                'Cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
                                default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                            };

                            // Determine action buttons based on status
                            $actions_html = '';
                            if ($booking['actions'] === 'PendingActions') {
                                $actions_html = '
                            <button class="inline-flex items-center justify-center gap-2 rounded-full bg-green-600 px-3 py-1 text-xs font-medium text-white transition-colors duration-300 hover:bg-green-700">
                                <i class="fa-solid fa-check"></i> Confirm
                            </button>
                            <button class="editBookingBtn inline-flex items-center justify-center gap-2 rounded-full bg-yellow-500 px-3 py-1 text-xs font-medium text-white transition-colors duration-300 hover:bg-yellow-600">
                                <i class="fa-solid fa-pen"></i> Edit
                            </button>
                            <button class="deleteBookingBtn inline-flex items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-1 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700">
                                <i class="fa-solid fa-trash-can"></i> Delete
                            </button>
                        ';
                            } elseif ($booking['actions'] === 'ConfirmedActions') {
                                $actions_html = '
                            <button class="editBookingBtn inline-flex items-center justify-center gap-2 rounded-full bg-yellow-500 px-3 py-1 text-xs font-medium text-white transition-colors duration-300 hover:bg-yellow-600">
                                <i class="fa-solid fa-pen"></i> Edit
                            </button>
                            <button class="inline-flex items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-1 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700">
                                <i class="fa-solid fa-times"></i> Cancel
                            </button>
                        ';
                            } elseif ($booking['actions'] === 'CancelledActions') {
                                $actions_html = '
                            <button class="deleteBookingBtn inline-flex items-center justify-center gap-2 rounded-full bg-red-800 px-3 py-1 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-900">
                                <i class="fa-solid fa-trash-can"></i> Delete
                            </button>
                        ';
                            }
                        ?>

                            <tr class="booking-row hover:bg-gray-50/50 dark:hover:bg-[#1A0F0B]/50 transition-colors duration-150" data-type="<?php echo $booking['type']; ?>" data-id="<?php echo $booking['id']; ?>">
                                <td class="px-3 py-4 whitespace-nowrap text-sm font-semibold text-[#6F4E37] dark:text-[#A0826D] booking-id">
                                    #<?php echo $booking['id']; ?>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm font-medium text-[#2B1A12] dark:text-[#FAF3E0] booking-name">
                                    <?php echo $booking['name']; ?>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-[#6F4E37] dark:text-[#A0826D] booking-date">
                                    <?php echo $booking['date']; ?>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-[#2B1A12] dark:text-[#FAF3E0] font-semibold booking-time-in">
                                    <?php echo $booking['time_in']; ?>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-[#2B1A12] dark:text-[#FAF3E0] font-semibold booking-time-out">
                                    <?php echo $booking['time_out']; ?>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm font-medium text-[#2B1A12] dark:text-[#FAF3E0] booking-type">
                                    <?php echo $booking['type']; ?>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $status_color; ?>">
                                        <?php echo $booking['status']; ?>
                                    </span>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-right text-sm font-medium flex flex-wrap gap-2 justify-end min-w-[150px]">
                                    <?php echo $actions_html; ?>
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="addBookingModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-sm hidden">
    <div class="w-full max-w-lg rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30">
        <form id="addBookingForm" class="p-8 space-y-6">
            <h2 class="text-2xl font-bold text-[#2B1A12]">Add New Booking</h2>

            <div>
                <label for="add_customer_name" class="block text-sm font-medium text-[#6F4E37]">Customer Name</label>
                <input type="text" id="add_customer_name" name="customer_name" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#C9964C] focus:ring-[#C9964C]">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="add_date" class="block text-sm font-medium text-[#6F4E37]">Date</label>
                    <input type="date" id="add_date" name="date" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#C9964C] focus:ring-[#C9964C]">
                </div>
                <div>
                    <label for="add_type" class="block text-sm font-medium text-[#6F4E37]">Type of Reservation</label>
                    <select id="add_type" name="type" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#C9964C] focus:ring-[#C9964C]">
                        <option value="Study">Study</option>
                        <option value="Event">Event</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="add_time_in" class="block text-sm font-medium text-[#6F4E37]">Time In</label>
                    <input type="time" id="add_time_in" name="time_in" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#C9964C] focus:ring-[#C9964C]">
                </div>
                <div>
                    <label for="add_time_out" class="block text-sm font-medium text-[#6F4E37]">Time Out</label>
                    <input type="time" id="add_time_out" name="time_out" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#C9964C] focus:ring-[#C9964C]">
                </div>
            </div>

            <input type="hidden" id="add_time" name="time">

            <div class="flex justify-end gap-4 pt-4">
                <button type="button" class="closeModalBtn rounded-full bg-gray-200 px-5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">Cancel</button>
                <button type="submit" class="rounded-full bg-[#2B1A12] px-5 py-2 text-sm font-medium text-white hover:bg-[#4a3223]">Save Booking</button>
            </div>
        </form>
    </div>
</div>

<div id="editBookingModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-sm hidden">
    <div class="w-full max-w-lg rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30">
        <form id="editBookingForm" class="p-8 space-y-6">
            <h2 class="text-2xl font-bold text-[#2B1A12]">Edit Booking</h2>

            <div>
                <label class="block text-sm font-medium text-[#6F4E37]">Booking ID</label>
                <p id="edit_booking_id_display" class="text-lg font-bold text-[#2B1A12] mt-1">#000</p>
            </div>
            <input type="hidden" id="edit_booking_id" name="booking_id">
            <div>
                <label for="edit_customer_name" class="block text-sm font-medium text-[#6F4E37]">Customer Name</label>
                <input type="text" id="edit_customer_name" name="customer_name" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#C9964C] focus:ring-[#C9964C]">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="edit_date" class="block text-sm font-medium text-[#6F4E37]">Date</label>
                    <input type="date" id="edit_date" name="date" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#C9964C] focus:ring-[#C9964C]">
                </div>
                <div>
                    <label for="edit_type" class="block text-sm font-medium text-[#6F4E37]">Type of Reservation</label>
                    <select id="edit_type" name="type" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#C9964C] focus:ring-[#C9964C]">
                        <option value="Study">Study</option>
                        <option value="Event">Event</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="edit_time_in" class="block text-sm font-medium text-[#6F4E37]">Time In</label>
                    <input type="time" id="edit_time_in" name="time_in" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#C9964C] focus:ring-[#C9964C]">
                </div>
                <div>
                    <label for="edit_time_out" class="block text-sm font-medium text-[#6F4E37]">Time Out</label>
                    <input type="time" id="edit_time_out" name="time_out" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#C9964C] focus:ring-[#C9964C]">
                </div>
            </div>
            <input type="hidden" id="edit_combined_time" name="combined_time">


            <div class="flex justify-end gap-4 pt-4">
                <button type="button" class="closeModalBtn rounded-full bg-gray-200 px-5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">Cancel</button>
                <button type="submit" class="rounded-full bg-[#2B1A12] px-5 py-2 text-sm font-medium text-white hover:bg-[#4a3223]">Update Booking</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-sm hidden">
    <div class="w-full max-w-sm rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30">
        <div class="p-8 text-center">
            <i class="fa-solid fa-triangle-exclamation text-5xl text-red-500 mb-4"></i>
            <h2 class="text-2xl font-bold text-[#2B1A12]">Delete Booking?</h2>
            <p class="text-md text-[#6F4E37] mt-2">Are you sure you want to permanently delete this booking? This action cannot be undone.</p>

            <div class="flex justify-center gap-4 pt-6">
                <button id="cancelDeleteBtn" class="rounded-full bg-gray-200 px-5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">Cancel</button>
                <button id="confirmDeleteBtn" class="rounded-full bg-red-600 px-5 py-2 text-sm font-medium text-white hover:bg-red-700">Delete</button>
            </div>
        </div>
    </div>
</div>

<?php include '../components/footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // --- Modal Elements ---
        const addBookingModal = document.getElementById('addBookingModal');
        const editBookingModal = document.getElementById('editBookingModal');
        const deleteConfirmModal = document.getElementById('deleteConfirmModal');

        // --- Modal Trigger Buttons ---
        const addBookingBtn = document.getElementById('addBookingBtn');
        const closeModalBtns = document.querySelectorAll('.closeModalBtn');
        const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

        // --- Forms ---
        const addBookingForm = document.getElementById('addBookingForm');
        const editBookingForm = document.getElementById('editBookingForm');

        // --- Table Body for Delegation ---
        const tableBody = document.getElementById('bookingTableBody');

        // --- Filter ---
        const filterSelect = document.getElementById('booking_type_filter');

        // Row to delete (for confirmation modal)
        let rowToDelete = null;

        /**
         * Converts a 24-hour time string (e.g., "14:30") into a
         * 12-hour AM/PM format (e.g., "2:30 PM").
         */
        function formatTime12(time24) {
            if (!time24) return ''; // Handle empty input
            const [hours, minutes] = time24.split(':');
            const h = parseInt(hours, 10);
            const m = parseInt(minutes, 10);
            const ampm = h >= 12 ? 'PM' : 'AM';
            const h12 = h % 12 || 12; // 0 or 12 should be 12
            const minStr = m < 10 ? '0' + m : m; // Add leading zero to minutes
            return `${h12}:${minStr} ${ampm}`;
        }

        /**
         * Converts a 12-hour time string (e.g., "2:30 PM") into a
         * 24-hour format (e.g., "14:30"). Used for <input type="time">.
         */
        function formatTime24(time12) {
            if (!time12) return '';
            const parts = time12.match(/(\d+):(\d+) (AM|PM)/i);
            if (!parts) return '';

            let h = parseInt(parts[1], 10);
            const m = parseInt(parts[2], 10);
            const ampm = parts[3].toUpperCase();

            if (ampm === 'PM' && h < 12) h += 12;
            if (ampm === 'AM' && h === 12) h = 0; // Midnight 12 AM is 00

            const h24 = h < 10 ? '0' + h : h;
            const mStr = m < 10 ? '0' + m : m;

            return `${h24}:${mStr}`;
        }

        /**
         * Converts a friendly date string (e.g., "Nov 20, 2025") into
         * YYYY-MM-DD format for <input type="date">.
         */
        function formatInputDate(dateStr) {
            if (!dateStr) return '';
            const dateObj = new Date(dateStr);
            if (isNaN(dateObj)) return ''; // Invalid date

            const year = dateObj.getFullYear();
            const month = (dateObj.getMonth() + 1).toString().padStart(2, '0');
            const day = dateObj.getDate().toString().padStart(2, '0');

            return `${year}-${month}-${day}`;
        }


        // --- 1. Filter Functionality ---
        filterSelect.addEventListener('change', function() {
            const filterValue = this.value.toLowerCase();
            const rows = tableBody.querySelectorAll('.booking-row');

            rows.forEach(row => {
                const rowType = row.dataset.type.toLowerCase();

                if (filterValue === 'all' || rowType === filterValue) {
                    row.style.display = ''; // Show row
                } else {
                    row.style.display = 'none'; // Hide row
                }
            });
        });

        // --- 2. Modal Controls ---

        // Show Add Modal
        if (addBookingBtn) {
            addBookingBtn.addEventListener('click', () => {
                addBookingForm.reset(); // Reset form when opening
                addBookingModal.classList.remove('hidden');
            });
        }

        // Hide Modals (on "Cancel" or "X" buttons)
        closeModalBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                btn.closest('.fixed').classList.add('hidden');
            });
        });

        // Hide Delete Modal (on "Cancel")
        if (cancelDeleteBtn) {
            cancelDeleteBtn.addEventListener('click', () => {
                deleteConfirmModal.classList.add('hidden');
                rowToDelete = null;
            });
        }

        // --- 3. CRUD Functionality (Event Delegation) ---

        tableBody.addEventListener('click', function(e) {
            const target = e.target.closest('button');
            if (!target) return; // Didn't click a button

            const row = target.closest('.booking-row');

            // --- Edit Button Clicked ---
            if (target.classList.contains('editBookingBtn')) {
                // 1. Get data from the row
                const id = row.dataset.id;
                const name = row.querySelector('.booking-name').textContent.trim();
                const dateStr = row.querySelector('.booking-date').textContent.trim();
                const type = row.querySelector('.booking-type').textContent.trim();
                const timeIn12h = row.querySelector('.booking-time-in').textContent.trim();
                const timeOut12h = row.querySelector('.booking-time-out').textContent.trim();

                // 2. Convert data for form fields
                const timeIn24h = formatTime24(timeIn12h);
                const timeOut24h = formatTime24(timeOut12h);
                const dateInputVal = formatInputDate(dateStr); // Convert "Nov 20, 2025" to "2025-11-20"

                // 3. Populate the edit form
                // =============================================
                // ===      POPULATE BOOKING ID DISPLAY      ===
                // =============================================
                editBookingForm.querySelector('#edit_booking_id_display').textContent = '#' + id;
                editBookingForm.querySelector('#edit_booking_id').value = id; // Set the hidden ID
                // =============================================
                editBookingForm.querySelector('#edit_customer_name').value = name;
                editBookingForm.querySelector('#edit_date').value = dateInputVal; // Set YYYY-MM-DD
                editBookingForm.querySelector('#edit_type').value = type;
                editBookingForm.querySelector('#edit_time_in').value = timeIn24h;
                editBookingForm.querySelector('#edit_time_out').value = timeOut24h;

                // 4. Show the edit modal
                editBookingModal.classList.remove('hidden');
            }

            // --- Delete Button Clicked ---
            if (target.classList.contains('deleteBookingBtn')) {
                // Store the row to be deleted
                rowToDelete = row;
                // Show the confirmation modal
                deleteConfirmModal.classList.remove('hidden');
            }
        });

        // --- 4. Confirm Delete ---
        if (confirmDeleteBtn) {
            confirmDeleteBtn.addEventListener('click', () => {
                if (rowToDelete) {
                    // Simulate deletion by removing the row from the table
                    // In a real app, you'd send an AJAX request to the server first
                    rowToDelete.remove();

                    // Hide modal and clear the stored row
                    deleteConfirmModal.classList.add('hidden');
                    rowToDelete = null;
                }
            });
        }

        // --- 5. Form Submissions (Simulated) ---

        // Add Booking Form
        if (addBookingForm) {
            addBookingForm.addEventListener('submit', (e) => {
                e.preventDefault();

                const timeInVal24 = document.getElementById('add_time_in').value;
                const timeOutVal24 = document.getElementById('add_time_out').value;
                const formattedTimeIn = formatTime12(timeInVal24);
                const formattedTimeOut = formatTime12(timeOutVal24);
                const combinedTime = `${formattedTimeIn} - ${formattedTimeOut}`;
                document.getElementById('add_time').value = combinedTime;

                console.log('New Booking Data:', {
                    name: document.getElementById('add_customer_name').value,
                    date: document.getElementById('add_date').value,
                    type: document.getElementById('add_type').value,
                    time_in_12h: formattedTimeIn,
                    time_out_12h: formattedTimeOut
                });
                alert('New booking saved (simulation)!');
                addBookingModal.classList.add('hidden');
                addBookingForm.reset();
            });
        }

        // Edit Booking Form
        if (editBookingForm) {
            editBookingForm.addEventListener('submit', (e) => {
                e.preventDefault();

                const timeInVal24 = document.getElementById('edit_time_in').value;
                const timeOutVal24 = document.getElementById('edit_time_out').value;
                const formattedTimeIn = formatTime12(timeInVal24);
                const formattedTimeOut = formatTime12(timeOutVal24);
                const combinedTime = `${formattedTimeIn} - ${formattedTimeOut}`;
                document.getElementById('edit_combined_time').value = combinedTime;

                console.log('Updated Booking Data:', {
                    id: document.getElementById('edit_booking_id').value,
                    name: document.getElementById('edit_customer_name').value,
                    date: document.getElementById('edit_date').value,
                    type: document.getElementById('edit_type').value,
                    time_in_12h: formattedTimeIn,
                    time_out_12h: formattedTimeOut
                });
                alert('Booking updated (simulation)!');
                editBookingModal.classList.add('hidden');
                // Here you would reload the table or update the row dynamically
            });
        }

    });
</script>