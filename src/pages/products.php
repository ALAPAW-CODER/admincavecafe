<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../../login.php');
    exit();
}

$title = "Manage Products | Admin"; // Updated page title
$page_title = "Manage Products"; // Updated page title

// Note: Assuming these files exist in the specified locations
include '../components/header.php'; // This should include the HTML <head> and Tailwind/FontAwesome links
include '../components/sidebar.php';
include '../components/topbar.php';
?>

<!-- 
    Assuming your header.php looks something like this:
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $title; ?></title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            body { font-family: 'Inter', sans-serif; }
        </style>
    </head>
    <body class="bg-[#FAF3E0] antialiased">
        <!-- ... rest of header, sidebar, topbar markup ... -->


<!-- Main Content Area -->
<div class="content p-8"> <!-- Added padding for spacing -->

    <!-- Page Header -->
    <div class="flex justify-between items-center mb-12">
        <div>
            <h2 class="text-4xl font-bold text-[#2B1A12]"><?php echo $page_title; ?></h2>
            <p class="text-lg text-[#6F4E37] mt-1">Add, edit, or remove products from your store.</p>
        </div>
        <button class="inline-flex items-center justify-center gap-2 rounded-full bg-[#2B1A12] px-6 py-3 text-sm font-medium text-[#FAF3E0] transition-colors duration-300 hover:bg-[#4a3223] focus:outline-none focus:ring-2 focus:ring-[#C9964C] focus:ring-offset-2 shadow-lg">
            <i class="fa-solid fa-plus"></i>
            Add New Product
        </button>
    </div>

    <!-- Products Grid -->
    <!-- This grid will list all your products. You would typically loop through database results here. -->
    <!-- Updated grid-cols-1 to grid-cols-2 for the mobile view -->
    <div class="grid grid-cols-2 gap-6 md:grid-cols-3 lg:grid-cols-4">

        <!-- Product 1: Iced Salted Spanish Latte -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https://placehold.co/600x750/6F4E37/FAF3E0?text=Iced+Salted+Spanish+Latte"
                    alt="Iced Salted Spanish Latte"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <!-- Reduced padding from p-6 to p-4 -->
            <div class="flex flex-1 flex-col p-4">
                <!-- Reduced text size from text-xl to text-lg -->
                <h3 class="text-lg font-semibold text-[#2B1A12]">Iced Salted Spanish Latte</h3>
                <!-- Reduced text size from text-lg to text-md -->
                <p class="text-md font-medium text-[#C9964C] mt-1">₱150.00</p>
                <!-- Reduced text size from text-sm to text-xs -->
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">Rich espresso with smooth cold milk and a hint of salt. A perfect balance of sweet and savory.</p>

                <!-- Admin Controls -->
                <!-- Reduced padding from pt-6 to pt-4 -->
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <!-- Reduced button padding and text size -->
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <!-- Reduced button padding and text size -->
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 2: Vanilla Latte -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https://placehold.co/600x750/A37A58/FAF3E0?text=Vanilla+Latte"
                    alt="Vanilla Latte"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <!-- Reduced padding from p-6 to p-4 -->
            <div class="flex flex-1 flex-col p-4">
                <!-- Reduced text size from text-xl to text-lg -->
                <h3 class="text-lg font-semibold text-[#2B1A12]">Vanilla Latte</h3>
                <!-- Reduced text size from text-lg to text-md -->
                <p class="text-md font-medium text-[#C9964C] mt-1">₱120.00</p>
                <!-- Reduced text size from text-sm to text-xs -->
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">Smooth latte with delicate vanilla flavor and creamy texture. A timeless classic.</p>

                <!-- Admin Controls -->
                <!-- Reduced padding from pt-6 to pt-4 -->
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <!-- Reduced button padding and text size -->
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <!-- Reduced button padding and text size -->
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 3: Iced Caramel Latte -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https://placehold.co/600x750/C9964C/2B1A12?text=Iced+Caramel+Latte"
                    alt="Iced Caramel Latte"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <!-- Reduced padding from p-6 to p-4 -->
            <div class="flex flex-1 flex-col p-4">
                <!-- Reduced text size from text-xl to text-lg -->
                <h3 class="text-lg font-semibold text-[#2B1A12]">Iced Caramel Latte</h3>
                <!-- Reduced text size from text-lg to text-md -->
                <p class="text-md font-medium text-[#C9964C] mt-1">₱130.00</p>
                <!-- Reduced text size from text-sm to text-xs -->
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">Cool and sweet caramel latte perfect for hot days. A delightful, indulgent treat.</p>

                <!-- Admin Controls -->
                <!-- Reduced padding from pt-6 to pt-4 -->
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <!-- Reduced button padding and text size -->
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <!-- Reduced button padding and text size -->
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Add more products here, ideally from a PHP loop -->

        <!-- Product 4: Plain Croissant (Pastry) -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https://placehold.co/600x750/E6B9A1/4A2C1A?text=Plain+Croissant"
                    alt="Plain Croissant"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <div class="flex flex-1 flex-col p-4">
                <h3 class="text-lg font-semibold text-[#2B1A12]">Plain Croissant</h3>
                <p class="text-md font-medium text-[#C9964C] mt-1">₱85.00</p>
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">Buttery, flaky, and freshly baked. A Parisian classic.</p>
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 5: Choco Chip Cookie (Pastry) -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https://placehold.co/600x750/D2A687/4A2C1A?text=Choco+Chip+Cookie"
                    alt="Choco Chip Cookie"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <div class="flex flex-1 flex-col p-4">
                <h3 class="text-lg font-semibold text-[#2B1A12]">Choco Chip Cookie</h3>
                <p class="text-md font-medium text-[#C9964C] mt-1">₱65.00</p>
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">Soft and chewy, loaded with rich chocolate chips.</p>
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 6: Blueberry Muffin (Pastry) -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https://placehold.co/600x750/C8B9D3/4A2C1A?text=Blueberry+Muffin"
                    alt="Blueberry Muffin"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <div class="flex flex-1 flex-col p-4">
                <h3 class="text-lg font-semibold text-[#2B1A12]">Blueberry Muffin</h3>
                <p class="text-md font-medium text-[#C9964C] mt-1">₱95.00</p>
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">A moist muffin bursting with fresh blueberries.</p>
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 7: Ube Ensaymada (Snack) -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https://placehold.co/600x750/D0B3E1/4A2C1A?text=Ube+Ensaymada"
                    alt="Ube Ensaymada"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <div class="flex flex-1 flex-col p-4">
                <h3 class="text-lg font-semibold text-[#2B1A12]">Ube Ensaymada</h3>
                <p class="text-md font-medium text-[#C9964C] mt-1">₱110.00</p>
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">Soft Filipino sweet bread with ube, butter, and cheese.</p>
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 8: Cheese Roll (Snack) -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https://placehold.co/600x750/F5E3A9/4A2C1A?text=Cheese+Roll"
                    alt="Cheese Roll"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <div class="flex flex-1 flex-col p-4">
                <h3 class="text-lg font-semibold text-[#2B1A12]">Cheese Roll</h3>
                <p class="text-md font-medium text-[#C9964C] mt-1">₱75.00</p>
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">Fluffy sweet roll with a creamy cheese filling.</p>
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 9: Americano (Hot) (Coffee) -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https://placehold.co/600x750/5B3C2B/FAF3E0?text=Americano"
                    alt="Americano (Hot)"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <div class="flex flex-1 flex-col p-4">
                <h3 class="text-lg font-semibold text-[#2B1A12]">Americano (Hot)</h3>
                <p class="text-md font-medium text-[#C9964C] mt-1">₱110.00</p>
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">Rich espresso shots topped with hot water.</p>
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 10: Espresso (Solo) (Coffee) -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https://placehold.co/600x750/3E271A/FAF3E0?text=Espresso"
                    alt="Espresso (Solo)"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <div class="flex flex-1 flex-col p-4">
                <h3 class="text-lg font-semibold text-[#2B1A12]">Espresso (Solo)</h3>
                <p class="text-md font-medium text-[#C9964C] mt-1">₱100.00</p>
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">A single, intense shot of pure coffee.</p>
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 11: Signature Cold Brew (Coffee) -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https://placehold.co/600x750/4A3223/FAF3E0?text=Cold+Brew"
                    alt="Signature Cold Brew"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <div class="flex flex-1 flex-col p-4">
                <h3 class="text-lg font-semibold text-[#2B1A12]">Signature Cold Brew</h3>
                <p class="text-md font-medium text-[#C9964C] mt-1">₱140.00</p>
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">Steeped for 20 hours for a smooth, low-acid taste.</p>
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 12: Matcha Latte (Tea) -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https://placehold.co/600x750/93C4A9/2B1A12?text=Matcha+Latte"
                    alt="Matcha Latte"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <div class="flex flex-1 flex-col p-4">
                <h3 class="text-lg font-semibold text-[#2B1A12]">Matcha Latte</h3>
                <p class="text-md font-medium text-[#C9964C] mt-1">₱160.00</p>
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">Premium Japanese matcha with creamy steamed milk.</p>
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Product 13: Hot Green Tea (Tea) -->
        <div class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 transition-all duration-300">
            <div class="relative overflow-hidden">
                <img src="https"
                    alt="Hot Green Tea"
                    class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <div class="flex flex-1 flex-col p-4">
                <h3 class="text-lg font-semibold text-[#2B1A12]">Hot Green Tea</h3>
                <p class="text-md font-medium text-[#C9964C] mt-1">₱90.00</p>
                <p class="mt-2 text-xs text-[#6F4E37] leading-relaxed">A soothing and refreshing cup of classic green tea.</p>
                <div class="mt-auto pt-4 grid grid-cols-2 gap-3">
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit
                    </button>
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-3 py-2 text-xs font-medium text-white transition-colors duration-300 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fa-solid fa-trash-can"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>


    </div>
</div>

<?php
// Assuming footer.php closes the body and html tags
include '../components/footer.php';
?>