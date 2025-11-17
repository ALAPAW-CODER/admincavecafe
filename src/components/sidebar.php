<?php
// Get the current page filename
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- MOBILE SIDEBAR BACKDROP -->
<div id="backdrop" class="fixed inset-0 z-20 hidden bg-black bg-opacity-40 md:hidden"
    onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<!-- Increased width (w-72), set default text to cream -->
<!-- Changed md:static to md:sticky and added md:top-0 -->
<aside id="sidebar"
    class="fixed left-0 top-0 z-30 flex h-screen w-72 transform flex-col bg-gradient-to-b from-[#5C4A2F] via-[#4A3728] to-[#3D2F1F] p-6 text-[#F5E6D3] shadow-2xl transition-transform duration-300 md:sticky md:top-0 md:translate-x-0 -translate-x-full">

    <!-- Logo Area -->
    <!-- Softer border-b -->
    <h2 class="flex items-center gap-3 border-b border-[#8B6F47] pb-4 text-2xl font-bold tracking-widest text-white">
        <img src="../img/logo.png" alt="Cave Cafe Logo" class="h-12 w-12 object-cover">
        Cave Café
    </h2>

    <!-- Navigation -->
    <nav class="mt-8 flex-1 space-y-2">
        <!-- 
            Active State Logic:
            Compares $current_page to this link's page.
            If it matches, apply 'bg-[#8B6F47] shadow-inner' (active state).
            If not, apply 'hover:bg-[#8B6F47] hover:shadow-md' (hover state).
        -->

        <!-- Dashboard Link -->
        <a href="../pages/dashboard.php"
            class="group flex items-center gap-4 rounded-lg px-4 py-3 transition-all duration-200
                  <?php echo ($current_page == 'dashboard.php') ? 'bg-[#8B6F47] shadow-inner' : 'hover:bg-[#8B6F47] hover:shadow-md'; ?>">
            <i class="fas fa-chart-line text-[#D7A86E] transition-colors group-hover:text-white"></i>
            <span class="font-medium transition-colors group-hover:text-white">Dashboard</span>
        </a>

        <!-- Products Link -->
        <a href="../pages/products.php"
            class="group flex items-center gap-4 rounded-lg px-4 py-3 transition-all duration-200
                  <?php echo ($current_page == 'products.php' || $current_page == 'admin_products.php') ? 'bg-[#8B6F47] shadow-inner' : 'hover:bg-[#8B6F47] hover:shadow-md'; ?>">
            <i class="fas fa-coffee text-[#D7A86E] transition-colors group-hover:text-white"></i>
            <span class="font-medium transition-colors group-hover:text-white">Products</span>
        </a>

        <!-- Orders Link -->
        <a href="../pages/orders.php"
            class="group flex items-center gap-4 rounded-lg px-4 py-3 transition-all duration-200
                  <?php echo ($current_page == 'orders.php') ? 'bg-[#8B6F47] shadow-inner' : 'hover:bg-[#8B6F47] hover:shadow-md'; ?>">
            <i class="fas fa-shopping-cart text-[#D7A86E] transition-colors group-hover:text-white"></i>
            <span class="font-medium transition-colors group-hover:text-white">Orders</span>
        </a>

        <a href="../pages/booking.php"
            class="group flex items-center gap-4 rounded-lg px-4 py-3 transition-all duration-200
                  <?php echo ($current_page == 'booking.php') ? 'bg-[#8B6F47] shadow-inner' : 'hover:bg-[#8B6F47] hover:shadow-md'; ?>">
            <!-- Changed icon from fa-shopping-cart to fa-calendar-alt -->
            <i class="fas fa-calendar-alt text-[#D7A86E] transition-colors group-hover:text-white"></i>
            <span class="font-medium transition-colors group-hover:text-white">Booking</span>
        </a>

        <!-- Customers Link -->
        <a href="../pages/customers.php"
            class="group flex items-center gap-4 rounded-lg px-4 py-3 transition-all duration-200
                   <?php echo ($current_page == 'customers.php') ? 'bg-[#8B6F47] shadow-inner' : 'hover:bg-[#8B6F47] hover:shadow-md'; ?>">
            <i class="fas fa-users text-[#D7A86E] transition-colors group-hover:text-white"></i>
            <span class="font-medium transition-colors group-hover:text-white">Customers</span>
        </a>
    </nav>

    <!-- Divider -->
    <hr class="my-5 border-[#8B6F47]">

    <!-- Logout Button -->
    <!-- Replaced harsh red with an elegant, in-theme 'ghost button' -->
    <!-- <a href="logout.php"
        class="group flex w-full items-center justify-center gap-3 rounded-lg border border-[#8B6F47] px-4 py-3 text-center font-medium text-[#F5E6D3] transition-all duration-200 hover:bg-[#8B6F47] hover:text-white hover:shadow-lg">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
    </a> -->
</aside>

<!-- Ensure you have this script linked to handle the mobile toggle -->
<!-- <script src="./src/script/index.js"></script> -->

<script src="../script/index.js"></script>