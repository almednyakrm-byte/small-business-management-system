<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('HTTP/1.1 401 Unauthorized');
    exit;
}

// Get user role
$userRole = $_SESSION['user_role'];

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check if user is admin to allow edit and delete operations
    if ($userRole == 'admin') {
        $sql = "SELECT * FROM المبيعات";
    } else {
        $sql = "SELECT * FROM المبيعات WHERE user_id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate input data
    if (!isset($inputData['product_name']) || !isset($inputData['quantity']) || !isset($inputData['price'])) {
        header('HTTP/1.1 400 Bad Request');
        exit;
    }

    // Sanitize input data
    $productName = htmlspecialchars($inputData['product_name']);
    $quantity = intval($inputData['quantity']);
    $price = floatval($inputData['price']);

    // Insert data into database
    $sql = "INSERT INTO المبيعات (product_name, quantity, price, user_id) VALUES (:product_name, :quantity, :price, :user_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':product_name', $productName);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();

    // Return success response
    header('HTTP/1.1 201 Created');
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Sale added successfully']);
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Check if user is admin to allow edit operations
    if ($userRole != 'admin') {
        header('HTTP/1.1 403 Forbidden');
        exit;
    }

    // Validate input data
    if (!isset($inputData['id']) || !isset($inputData['product_name']) || !isset($inputData['quantity']) || !isset($inputData['price'])) {
        header('HTTP/1.1 400 Bad Request');
        exit;
    }

    // Sanitize input data
    $id = intval($inputData['id']);
    $productName = htmlspecialchars($inputData['product_name']);
    $quantity = intval($inputData['quantity']);
    $price = floatval($inputData['price']);

    // Update data in database
    $sql = "UPDATE المبيعات SET product_name = :product_name, quantity = :quantity, price = :price WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':product_name', $productName);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->bindParam(':price', $price);
    $stmt->execute();

    // Return success response
    header('HTTP/1.1 200 OK');
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Sale updated successfully']);
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Check if user is admin to allow delete operations
    if ($userRole != 'admin') {
        header('HTTP/1.1 403 Forbidden');
        exit;
    }

    // Validate input data
    if (!isset($inputData['id'])) {
        header('HTTP/1.1 400 Bad Request');
        exit;
    }

    // Sanitize input data
    $id = intval($inputData['id']);

    // Delete data from database
    $sql = "DELETE FROM المبيعات WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return success response
    header('HTTP/1.1 200 OK');
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Sale deleted successfully']);
    exit;
}

// Return error response for invalid request method
header('HTTP/1.1 405 Method Not Allowed');
exit;