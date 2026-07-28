<?php
// Import database connection
require_once 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'You must be logged in to access this resource']);
    exit;
}

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Initialize database connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET requests
if ($method == 'GET') {
    // Validate and sanitize input
    $sessionId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if ($sessionId === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid session ID']);
        exit;
    }

    // Prepare and execute SQL query
    $stmt = $pdo->prepare('SELECT * FROM sessions WHERE id = :id');
    $stmt->bindParam(':id', $sessionId);
    $stmt->execute();

    // Process output
    $session = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($session === false) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Session not found']);
        exit;
    }

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($session);
    exit;
}

// Handle POST requests
if ($method == 'POST') {
    // Validate and sanitize input
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input === null) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request body']);
        exit;
    }

    $name = filter_var($input['name'] ?? null, FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'] ?? null, FILTER_SANITIZE_STRING);
    $startDate = filter_var($input['start_date'] ?? null, FILTER_SANITIZE_STRING);
    $endDate = filter_var($input['end_date'] ?? null, FILTER_SANITIZE_STRING);

    if ($name === null || $description === null || $startDate === null || $endDate === null) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // Prepare and execute SQL query
    $stmt = $pdo->prepare('INSERT INTO sessions (name, description, start_date, end_date) VALUES (:name, :description, :start_date, :end_date)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':start_date', $startDate);
    $stmt->bindParam(':end_date', $endDate);
    $stmt->execute();

    // Process output
    $sessionId = $pdo->lastInsertId();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $sessionId]);
    exit;
}

// Handle PUT requests
if ($method == 'PUT') {
    // Check if the user is an admin
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] === false) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to edit this resource']);
        exit;
    }

    // Validate and sanitize input
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input === null) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request body']);
        exit;
    }

    $sessionId = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    if ($sessionId === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid session ID']);
        exit;
    }

    $name = filter_var($input['name'] ?? null, FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'] ?? null, FILTER_SANITIZE_STRING);
    $startDate = filter_var($input['start_date'] ?? null, FILTER_SANITIZE_STRING);
    $endDate = filter_var($input['end_date'] ?? null, FILTER_SANITIZE_STRING);

    if ($name === null || $description === null || $startDate === null || $endDate === null) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // Prepare and execute SQL query
    $stmt = $pdo->prepare('UPDATE sessions SET name = :name, description = :description, start_date = :start_date, end_date = :end_date WHERE id = :id');
    $stmt->bindParam(':id', $sessionId);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':start_date', $startDate);
    $stmt->bindParam(':end_date', $endDate);
    $stmt->execute();

    // Process output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Session updated successfully']);
    exit;
}

// Handle DELETE requests
if ($method == 'DELETE') {
    // Check if the user is an admin
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] === false) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to delete this resource']);
        exit;
    }

    // Validate and sanitize input
    $sessionId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if ($sessionId === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid session ID']);
        exit;
    }

    // Prepare and execute SQL query
    $stmt = $pdo->prepare('DELETE FROM sessions WHERE id = :id');
    $stmt->bindParam(':id', $sessionId);
    $stmt->execute();

    // Process output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Session deleted successfully']);
    exit;
}

// Handle unknown requests
http_response_code(405);
header('Content-Type: application/json');
echo json_encode(['error' => 'Method not allowed']);
exit;