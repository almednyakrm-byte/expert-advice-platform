**edit_sessions.php**

<?php
// Check if id is provided in URL
if (!isset($_GET['id'])) {
    header('Location: list_sessions.php');
    exit;
}

// Validate session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include header
include 'header.php';

// Fetch existing record details
$id = $_GET['id'];
$data = json_decode(file_get_contents('../backend/sessions.php?id=' . $id), true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found.';
    include 'footer.php';
    exit;
}

// Set page title
$page_title = 'Edit Session';

// Include form
include 'edit_sessions_form.php';
?>

<script>
    // Fetch existing record details via GET
    fetch('../backend/sessions.php?id=<?php echo $id; ?>')
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('edit_sessions_form').elements['title'].value = data.title;
            document.getElementById('edit_sessions_form').elements['description'].value = data.description;
            document.getElementById('edit_sessions_form').elements['start_date'].value = data.start_date;
            document.getElementById('edit_sessions_form').elements['end_date'].value = data.end_date;
        })
        .catch(error => console.error('Error:', error));
</script>

<?php
// Include footer
include 'footer.php';
?>


**edit_sessions_form.php**

<form id="edit_sessions_form" method="post" action="../backend/sessions.php">
    <div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-md">
        <h2 class="text-lg font-bold text-blue-500 mb-4">Edit Session</h2>
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
            <input type="text" id="title" name="title" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-orange-300 focus:border-orange-300">
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea id="description" name="description" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-orange-300 focus:border-orange-300"></textarea>
        </div>
        <div class="mb-4">
            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
            <input type="date" id="start_date" name="start_date" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-orange-300 focus:border-orange-300">
        </div>
        <div class="mb-4">
            <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
            <input type="date" id="end_date" name="end_date" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-orange-300 focus:border-orange-300">
        </div>
        <button type="submit" class="bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded">Update Session</button>
    </div>
</form>

<script>
    // Submit form via AJAX PUT request
    document.getElementById('edit_sessions_form').addEventListener('submit', function(event) {
        event.preventDefault();
        fetch('../backend/sessions.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: <?php echo $id; ?>,
                title: document.getElementById('title').value,
                description: document.getElementById('description').value,
                start_date: document.getElementById('start_date').value,
                end_date: document.getElementById('end_date').value
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'list_sessions.php';
            } else {
                console.error('Error:', data.error);
            }
        })
        .catch(error => console.error('Error:', error));
    });
</script>


**header.php**

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css">
</head>
<body>
    <header class="bg-blue-500 text-white p-4">
        <nav class="container mx-auto flex justify-between">
            <a href="list_sessions.php" class="text-lg font-bold">Sessions</a>
            <a href="logout.php" class="text-lg font-bold">Logout</a>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <?php echo $content; ?>
    </main>
</body>
</html>


**footer.php**

<footer class="bg-gray-200 text-gray-700 p-4">
    <p>&copy; 2023 Sessions</p>
</footer>


**sessions.php (backend)**

<?php
// Check if id is provided in URL
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'ID not provided'));
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    echo json_encode(array('error' => 'Connection failed'));
    exit;
}

// Fetch existing record details
$id = $_GET['id'];
$sql = "SELECT * FROM sessions WHERE id = '$id'";
$result = $conn->query($sql);

// Check if record exists
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo json_encode(array('error' => 'Record not found'));
}

// Close connection
$conn->close();
?>


**sessions.php (update)**

<?php
// Check if id is provided in URL
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'ID not provided'));
    exit;
}

// Check if method is PUT
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    echo json_encode(array('error' => 'Invalid method'));
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    echo json_encode(array('error' => 'Connection failed'));
    exit;
}

// Fetch existing record details
$id = $_GET['id'];
$data = json_decode(file_get_contents('php://input'), true);

// Update record
$sql = "UPDATE sessions SET title = '$data[title]', description = '$data[description]', start_date = '$data[start_date]', end_date = '$data[end_date]' WHERE id = '$id'";
if ($conn->query($sql) === TRUE) {
    echo json_encode(array('success' => 'Record updated successfully'));
} else {
    echo json_encode(array('error' => 'Error updating record'));
}

// Close connection
$conn->close();
?>