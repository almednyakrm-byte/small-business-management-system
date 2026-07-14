<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method === 'GET') {
    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get all purchases
    $stmt = $pdo->prepare('SELECT * FROM purchases');
    $stmt->execute();
    $purchases = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return purchases
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($purchases);
}

// Handle POST request
elseif ($method === 'POST') {
    // Get purchase data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate purchase data
    if (!isset($data['product_id']) || !isset($data['quantity']) || !isset($data['price'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize purchase data
    $data['product_id'] = (int) $data['product_id'];
    $data['quantity'] = (int) $data['quantity'];
    $data['price'] = (float) $data['price'];

    // Insert purchase
    $stmt = $pdo->prepare('INSERT INTO purchases (product_id, quantity, price, user_id) VALUES (:product_id, :quantity, :price, :user_id)');
    $stmt->execute($data);

    // Return purchase ID
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('purchase_id' => $pdo->lastInsertId()));
}

// Handle PUT request
elseif ($method === 'PUT') {
    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get purchase ID and data
    $purchaseID = (int) $_GET['id'];
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate purchase data
    if (!isset($data['product_id']) || !isset($data['quantity']) || !isset($data['price'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize purchase data
    $data['product_id'] = (int) $data['product_id'];
    $data['quantity'] = (int) $data['quantity'];
    $data['price'] = (float) $data['price'];

    // Update purchase
    $stmt = $pdo->prepare('UPDATE purchases SET product_id = :product_id, quantity = :quantity, price = :price WHERE id = :id');
    $stmt->execute(array_merge($data, array('id' => $purchaseID)));

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Purchase updated successfully'));
}

// Handle DELETE request
elseif ($method === 'DELETE') {
    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get purchase ID
    $purchaseID = (int) $_GET['id'];

    // Delete purchase
    $stmt = $pdo->prepare('DELETE FROM purchases WHERE id = :id');
    $stmt->execute(array('id' => $purchaseID));

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Purchase deleted successfully'));
}

// Return error message for invalid request method
else {
    http_response_code(405);
    echo json_encode(array('error' => 'Method not allowed'));
}