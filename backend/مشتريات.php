<?php
// Import the database connection file
require_once 'db.php';

// Initialize the database connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);

// Function to validate user role
function validateUserRole($role) {
    // For this example, we assume the user role is stored in a session variable
    if ($_SESSION['user_role'] !== $role) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate user role
    validateUserRole('user');

    // Prepare the SQL query
    $stmt = $pdo->prepare('SELECT * FROM مشتريات');

    // Execute the query
    $stmt->execute();

    // Fetch the results
    $results = $stmt->fetchAll();

    // Set the HTTP response status code and headers
    http_response_code(200);
    header('Content-Type: application/json');

    // Output the results
    echo json_encode($results);
}

// Handle POST requests
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate user role
    validateUserRole('admin');

    // Read the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate the input data
    if (!isset($data['name']) || !isset($data['quantity']) || !isset($data['price'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('INSERT INTO مشتريات (name, quantity, price) VALUES (:name, :quantity, :price)');

    // Bind the parameters
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':quantity', $data['quantity']);
    $stmt->bindParam(':price', $data['price']);

    // Execute the query
    $stmt->execute();

    // Set the HTTP response status code and headers
    http_response_code(201);
    header('Content-Type: application/json');

    // Output the inserted data
    echo json_encode(['message' => 'Data inserted successfully']);
}

// Handle PUT requests
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate user role
    validateUserRole('admin');

    // Read the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate the input data
    if (!isset($data['id']) || !isset($data['name']) || !isset($data['quantity']) || !isset($data['price'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('UPDATE مشتريات SET name = :name, quantity = :quantity, price = :price WHERE id = :id');

    // Bind the parameters
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':quantity', $data['quantity']);
    $stmt->bindParam(':price', $data['price']);

    // Execute the query
    $stmt->execute();

    // Set the HTTP response status code and headers
    http_response_code(200);
    header('Content-Type: application/json');

    // Output the updated data
    echo json_encode(['message' => 'Data updated successfully']);
}

// Handle DELETE requests
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate user role
    validateUserRole('admin');

    // Read the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate the input data
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('DELETE FROM مشتريات WHERE id = :id');

    // Bind the parameters
    $stmt->bindParam(':id', $data['id']);

    // Execute the query
    $stmt->execute();

    // Set the HTTP response status code and headers
    http_response_code(200);
    header('Content-Type: application/json');

    // Output the deleted data
    echo json_encode(['message' => 'Data deleted successfully']);
}

// Handle invalid request methods
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}