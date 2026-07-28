**create_clients.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../backend/config.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert data into database
        $sql = "INSERT INTO clients (name, email, phone, address) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $phone, $address]);

        // Redirect back to list page
        header('Location: list_clients.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Client</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded shadow-md">
        <h1 class="text-2xl font-bold text-blue-500 mb-4">Create Client</h1>
        <form action="" method="post" class="space-y-4">
            <div class="flex flex-col">
                <label for="name" class="text-sm font-bold text-gray-700">Name:</label>
                <input type="text" id="name" name="name" class="px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-orange-300 focus:border-orange-300" required>
            </div>
            <div class="flex flex-col">
                <label for="email" class="text-sm font-bold text-gray-700">Email:</label>
                <input type="email" id="email" name="email" class="px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-orange-300 focus:border-orange-300" required>
            </div>
            <div class="flex flex-col">
                <label for="phone" class="text-sm font-bold text-gray-700">Phone:</label>
                <input type="tel" id="phone" name="phone" class="px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-orange-300 focus:border-orange-300" required>
            </div>
            <div class="flex flex-col">
                <label for="address" class="text-sm font-bold text-gray-700">Address:</label>
                <textarea id="address" name="address" class="px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-orange-300 focus:border-orange-300" required></textarea>
            </div>
            <button type="submit" name="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create Client</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: '../backend/clients.php',
                    data: $(this).serialize(),
                    success: function(data) {
                        if (data == 'success') {
                            window.location.href = 'list_clients.php';
                        } else {
                            alert('Error creating client');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**clients.php (backend)**

<?php
require_once '../config.php';

// Check if form data has been sent
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['phone']) && isset($_POST['address'])) {
    // Insert data into database
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $sql = "INSERT INTO clients (name, email, phone, address) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $email, $phone, $address]);

    echo 'success';
} else {
    echo 'error';
}