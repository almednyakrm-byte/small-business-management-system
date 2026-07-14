<?php
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تطبيق للأعمال التجارية الصغيرة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="h-screen bg-gray-200">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl text-blue-500 font-bold">مرحباً!</h1>
            <button onclick="logout()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                تسجيل الخروج
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="glass p-4 rounded">
                <h2 class="text-lg text-blue-500 font-bold mb-2">مبيعات</h2>
                <p id="sales" class="text-lg font-bold">0</p>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg text-blue-500 font-bold mb-2">مشتريات</h2>
                <p id="purchases" class="text-lg font-bold">0</p>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg text-blue-500 font-bold mb-2">مخازن</h2>
                <p id="inventory" class="text-lg font-bold">0</p>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg text-blue-500 font-bold mb-2">إجمالي</h2>
                <p id="total" class="text-lg font-bold">0</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
            <a href="sales.php" class="glass p-4 rounded flex justify-center items-center">
                <h2 class="text-lg text-blue-500 font-bold">إدارة مبيعات</h2>
            </a>
            <a href="purchases.php" class="glass p-4 rounded flex justify-center items-center">
                <h2 class="text-lg text-blue-500 font-bold">إدارة مشتريات</h2>
            </a>
            <a href="inventory.php" class="glass p-4 rounded flex justify-center items-center">
                <h2 class="text-lg text-blue-500 font-bold">إدارة مخازن</h2>
            </a>
        </div>
    </div>

    <script>
        function logout() {
            window.location.href = 'logout.php';
        }

        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('sales').innerText = data.sales;
                document.getElementById('purchases').innerText = data.purchases;
                document.getElementById('inventory').innerText = data.inventory;
                document.getElementById('total').innerText = data.total;
            });
    </script>
</body>
</html>