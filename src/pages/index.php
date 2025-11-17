<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../../login.php');
    exit();
}

$title = "Dashboard | Admin";
$page_title = "Dashboard";

include '../components/header.php';
include '../components/sidebar.php';
include '../components/topbar.php';
?>

<div class="content">
    <h2>Welcome to the Admin Products</h2>
</div>

<?php include '../components/footer.php'; ?>