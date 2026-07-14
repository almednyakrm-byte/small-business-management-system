<?php
// create_مخازن.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

include '../config.php';

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة مخزن</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto p-4 bg-gray-200 rounded-lg shadow-md mt-10">
        <h2 class="text-2xl text-blue-500 font-bold mb-4">إضافة مخزن</h2>
        <form id="create-mkhzan-form">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-bold mb-2">اسم المخزن</label>
                <input type="text" id="name" name="name" class="block w-full p-2 bg-gray-100 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
            </div>
            <div class="mb-4">
                <label for="address" class="block text-gray-700 font-bold mb-2">عنوان المخزن</label>
                <input type="text" id="address" name="address" class="block w-full p-2 bg-gray-100 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-gray-700 font-bold mb-2">رقم الهاتف</label>
                <input type="tel" id="phone" name="phone" class="block w-full p-2 bg-gray-100 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
            </div>
            <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:ring-blue-500">إضافة</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-mkhzan-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: '../backend/مخازن.php',
                    data: $(this).serialize(),
                    success: function() {
                        window.location.href = 'list_مخازن.php';
                    }
                });
            });
        });
    </script>
</body>
</html>