<?php
// edit_مشتريات.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_مشتريات.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل مشتريات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-5xl mx-auto p-4 mt-10 bg-gray-200 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-blue-500 mb-4">تعديل مشتريات</h2>
        <form id="edit-form">
            <div class="grid grid-cols-1 gap-4 mb-4">
                <label for="name" class="text-gray-600">اسم المشتري</label>
                <input type="text" id="name" name="name" class="p-2 border border-gray-400 rounded-lg">
            </div>
            <div class="grid grid-cols-1 gap-4 mb-4">
                <label for="quantity" class="text-gray-600">الكمية</label>
                <input type="number" id="quantity" name="quantity" class="p-2 border border-gray-400 rounded-lg">
            </div>
            <div class="grid grid-cols-1 gap-4 mb-4">
                <label for="price" class="text-gray-600">السعر</label>
                <input type="number" id="price" name="price" class="p-2 border border-gray-400 rounded-lg">
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">تعديل</button>
        </form>
    </div>

    <script>
        const id = <?php echo $id; ?>;
        const form = document.getElementById('edit-form');

        // Fetch existing record details
        fetch(`../backend/مشتريات.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('name').value = data.name;
                document.getElementById('quantity').value = data.quantity;
                document.getElementById('price').value = data.price;
            });

        // Submit form using AJAX
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            fetch('../backend/مشتريات.php', {
                method: 'PUT',
                body: JSON.stringify({
                    id: id,
                    name: formData.get('name'),
                    quantity: formData.get('quantity'),
                    price: formData.get('price')
                }),
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_مشتريات.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
        });
    </script>
</body>
</html>