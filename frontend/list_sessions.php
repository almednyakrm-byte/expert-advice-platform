**list_sessions.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sessions</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .bg-blue-500 {
            background-color: #1a73e8;
        }
        .text-orange-300 {
            color: #ff9900;
        }
    </style>
</head>
<body>
    <header class="bg-blue-500 p-4 text-white">
        <nav class="container mx-auto flex justify-between">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <span class="text-orange-300"><?= $_SESSION['username'] ?></span>
                <button class="ml-4 bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">Logout</button>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Sessions</h1>
        <button class="bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_sessions.php'">Add New Item</button>
        <div class="flex justify-between mb-4">
            <input type="search" id="search" class="w-full p-2 mb-4 border border-gray-400 rounded" placeholder="Search...">
            <button class="bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">Search</button>
        </div>
        <table class="w-full border-collapse border border-gray-400">
            <thead>
                <tr>
                    <th class="p-2 border border-gray-400">ID</th>
                    <th class="p-2 border border-gray-400">Name</th>
                    <th class="p-2 border border-gray-400">Actions</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $records = fetchRecords();
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td class="p-2 border border-gray-400"><?= $record['id'] ?></td>
                        <td class="p-2 border border-gray-400"><?= $record['name'] ?></td>
                        <td class="p-2 border border-gray-400">
                            <a href="edit_sessions.php?id=<?= $record['id'] ?>" class="text-orange-300 hover:text-orange-400">Edit</a>
                            <button class="ml-4 bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(<?= $record['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>

    <script>
        // Search records
        function searchRecords() {
            const search = document.getElementById('search').value;
            fetch('../backend/sessions.php?search=' + search)
                .then(response => response.json())
                .then(data => {
                    const records = document.getElementById('records');
                    records.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="p-2 border border-gray-400">${record.id}</td>
                            <td class="p-2 border border-gray-400">${record.name}</td>
                            <td class="p-2 border border-gray-400">
                                <a href="edit_sessions.php?id=${record.id}" class="text-orange-300 hover:text-orange-400">Edit</a>
                                <button class="ml-4 bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">Delete</button>
                            </td>
                        `;
                        records.appendChild(row);
                    });
                });
        }

        // Delete record
        function deleteRecord(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                fetch('../backend/sessions.php?id=' + id, { method: 'DELETE' })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Record deleted successfully!');
                            location.reload();
                        } else {
                            alert('Error deleting record!');
                        }
                    });
            }
        }

        // Fetch records from backend
        function fetchRecords() {
            return fetch('../backend/sessions.php')
                .then(response => response.json())
                .then(data => data.records);
        }
    </script>
</body>
</html>


**backend/sessions.php**

<?php
// Database connection
$dsn = 'mysql:host=localhost;dbname=sessions';
$username = 'root';
$password = '';

try {
    $pdo = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
    exit;
}

// Search records
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $stmt = $pdo->prepare('SELECT * FROM sessions WHERE name LIKE :search');
    $stmt->bindParam(':search', $search);
    $stmt->execute();
    $records = $stmt->fetchAll();
} else {
    $records = $pdo->query('SELECT * FROM sessions')->fetchAll();
}

// Delete record
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare('DELETE FROM sessions WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    echo json_encode(['success' => true]);
    exit;
}

// Fetch records
echo json_encode(['records' => $records]);