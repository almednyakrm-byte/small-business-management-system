<?php
// Start the session to handle user authentication
session_start();

// Import the database connection file
require_once 'db.php';

// Check if the request method is GET or POST
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check the current session status
    if (isset($_SESSION['user_id'])) {
        // If the user is logged in, return the user ID
        echo json_encode(['status' => 'logged_in', 'user_id' => $_SESSION['user_id']]);
    } else {
        // If the user is not logged in, return a logged out status
        echo json_encode(['status' => 'logged_out']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check the action parameter to determine the action to perform
    if (isset($_POST['action'])) {
        // Check if the action is login
        if ($_POST['action'] === 'login') {
            // Check if the username and password fields are set
            if (isset($_POST['username']) && isset($_POST['password'])) {
                // Prepare the SQL query to select the user data
                $stmt = $conn->prepare('SELECT * FROM users WHERE username = ?');
                $stmt->bind_param('s', $_POST['username']);
                $stmt->execute();
                $result = $stmt->get_result();

                // Check if the user exists
                if ($result->num_rows > 0) {
                    // Fetch the user data
                    $user_data = $result->fetch_assoc();

                    // Verify the password using password_verify()
                    if (password_verify($_POST['password'], $user_data['password'])) {
                        // If the password is correct, start a new session
                        $_SESSION['user_id'] = $user_data['id'];
                        echo json_encode(['status' => 'login_success']);
                    } else {
                        // If the password is incorrect, return an error message
                        echo json_encode(['status' => 'login_failed', 'error' => 'Invalid password']);
                    }
                } else {
                    // If the user does not exist, return an error message
                    echo json_encode(['status' => 'login_failed', 'error' => 'User not found']);
                }
            } else {
                // If the username or password field is missing, return an error message
                echo json_encode(['status' => 'login_failed', 'error' => 'Missing fields']);
            }
        } elseif ($_POST['action'] === 'register') {
            // Check if the username, email, and password fields are set
            if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
                // Check if the username and email are valid
                if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) && strlen($_POST['username']) > 3) {
                    // Prepare the SQL query to insert the new user data
                    $stmt = $conn->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
                    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $stmt->bind_param('sss', $_POST['username'], $_POST['email'], $password_hash);

                    // Check if the query was executed successfully
                    if ($stmt->execute()) {
                        // If the query was successful, start a new session
                        $_SESSION['user_id'] = $conn->insert_id;
                        echo json_encode(['status' => 'register_success']);
                    } else {
                        // If the query failed, return an error message
                        echo json_encode(['status' => 'register_failed', 'error' => 'Database error']);
                    }
                } else {
                    // If the username or email is invalid, return an error message
                    echo json_encode(['status' => 'register_failed', 'error' => 'Invalid username or email']);
                }
            } else {
                // If the username, email, or password field is missing, return an error message
                echo json_encode(['status' => 'register_failed', 'error' => 'Missing fields']);
            }
        } elseif ($_POST['action'] === 'logout') {
            // Unset the user ID from the session
            unset($_SESSION['user_id']);
            // Destroy the session
            session_destroy();
            echo json_encode(['status' => 'logout_success']);
        }
    }
} else {
    // If the request method is not GET or POST, return an error message
    echo json_encode(['status' => 'error', 'error' => 'Invalid request method']);
}