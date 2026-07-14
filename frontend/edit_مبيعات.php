<?php
// edit_مبيعات.php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_مبيعات.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل مبيعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto p-4 bg-gray-200 rounded-md shadow-md mt-10">
        <h2 class="text-2xl text-blue-500 font-bold mb-4">تعديل مبيعات</h2>
        <form id="edit-form">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">اسم المنتج</label>
                <input type="text" id="name" name="name" class="block w-full p-2 border border-gray-400 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="mb-4">
                <label for="quantity" class="block text-gray-700 text-sm font-bold mb-2">الكمية</label>
                <input type="number" id="quantity" name="quantity" class="block w-full p-2 border border-gray-400 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="mb-4">
                <label for="price" class="block text-gray-700 text-sm font-bold mb-2">السعر</label>
                <input type="number" id="price" name="price" class="block w-full p-2 border border-gray-400 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">حفظ التعديلات</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            var id = '<?php echo $id; ?>';
            $.ajax({
                type: 'GET',
                url: '../backend/مبيعات.php?id=' + id,
                dataType: 'json',
                success: function(data) {
                    $('#name').val(data.name);
                    $('#quantity').val(data.quantity);
                    $('#price').val(data.price);
                }
            });

            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = {
                    'name': $('#name').val(),
                    'quantity': $('#quantity').val(),
                    'price': $('#price').val()
                };
                $.ajax({
                    type: 'PUT',
                    url: '../backend/مبيعات.php',
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    success: function(data) {
                        window.location.href = 'list_مبيعات.php';
                    }
                });
            });
        });
    </script>
</body>
</html>