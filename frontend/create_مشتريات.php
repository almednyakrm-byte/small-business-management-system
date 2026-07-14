<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Get module slug
$mod_slug = 'مشتريات';

// Page title
$page_title = 'Create ' . $mod_slug;

// Include header
include 'header.php';
?>

<!-- Content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
    <h1 class="text-3xl text-blue-500 font-bold mb-4"><?= $page_title ?></h1>
    <form id="create-form">
        <div class="mb-4">
            <label for="date" class="block text-gray-200 text-sm font-medium mb-2">Date</label>
            <input type="date" id="date" name="date" class="block p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 w-full" required>
        </div>
        <div class="mb-4">
            <label for="supplier" class="block text-gray-200 text-sm font-medium mb-2">Supplier</label>
            <input type="text" id="supplier" name="supplier" class="block p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 w-full" required>
        </div>
        <div class="mb-4">
            <label for="item" class="block text-gray-200 text-sm font-medium mb-2">Item</label>
            <input type="text" id="item" name="item" class="block p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 w-full" required>
        </div>
        <div class="mb-4">
            <label for="quantity" class="block text-gray-200 text-sm font-medium mb-2">Quantity</label>
            <input type="number" id="quantity" name="quantity" class="block p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 w-full" required>
        </div>
        <div class="mb-4">
            <label for="price" class="block text-gray-200 text-sm font-medium mb-2">Price</label>
            <input type="number" id="price" name="price" class="block p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 w-full" required>
        </div>
        <div class="mb-4">
            <label for="total" class="block text-gray-200 text-sm font-medium mb-2">Total</label>
            <input type="number" id="total" name="total" class="block p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 w-full" required>
        </div>
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create</button>
    </form>
</div>

<!-- Include footer -->
<?php include 'footer.php'; ?>

<!-- AJAX JavaScript -->
<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/<?= $mod_slug ?>.php',
                data: $(this).serialize(),
                success: function() {
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                }
            });
        });
    });
</script>