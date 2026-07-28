<?php
// Import database connection
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Get client ID from URL
$client_id = isset($_GET['id']) ? $_GET['id'] : null;

// Get input data
$input_data = json_decode(file_get_contents('php://input'), true);
if (empty($input_data)) {
    $input_data = $_POST;
}

// Initialize database connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET requests
if ($method == 'GET') {
    // Check if client ID is provided
    if ($client_id) {
        // Get client by ID
        $stmt = $pdo->prepare('SELECT * FROM clients WHERE id = :id');
        $stmt->bindParam(':id', $client_id);
        $stmt->execute();
        $client = $stmt->fetch();
        if ($client) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($client);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Client not found']);
        }
    } else {
        // Get all clients
        $stmt = $pdo->prepare('SELECT * FROM clients');
        $stmt->execute();
        $clients = $stmt->fetchAll();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($clients);
    }
}

// Handle POST requests
elseif ($method == 'POST') {
    // Validate input data
    if (empty($input_data['name']) || empty($input_data['email'])) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Name and email are required']);
        exit;
    }

    // Insert new client
    $stmt = $pdo->prepare('INSERT INTO clients (name, email) VALUES (:name, :email)');
    $stmt->bindParam(':name', $input_data['name']);
    $stmt->bindParam(':email', $input_data['email']);
    $stmt->execute();
    $client_id = $pdo->lastInsertId();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $client_id, 'name' => $input_data['name'], 'email' => $input_data['email']]);
}

// Handle PUT requests
elseif ($method == 'PUT') {
    // Check if client ID is provided
    if (!$client_id) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Client ID is required']);
        exit;
    }

    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (empty($input_data['name']) || empty($input_data['email'])) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Name and email are required']);
        exit;
    }

    // Update client
    $stmt = $pdo->prepare('UPDATE clients SET name = :name, email = :email WHERE id = :id');
    $stmt->bindParam(':id', $client_id);
    $stmt->bindParam(':name', $input_data['name']);
    $stmt->bindParam(':email', $input_data['email']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['id' => $client_id, 'name' => $input_data['name'], 'email' => $input_data['email']]);
}

// Handle DELETE requests
elseif ($method == 'DELETE') {
    // Check if client ID is provided
    if (!$client_id) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Client ID is required']);
        exit;
    }

    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Delete client
    $stmt = $pdo->prepare('DELETE FROM clients WHERE id = :id');
    $stmt->bindParam(':id', $client_id);
    $stmt->execute();
    http_response_code(204);
    header('Content-Type: application/json');
}

// Handle other requests
else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Method not allowed']);
}