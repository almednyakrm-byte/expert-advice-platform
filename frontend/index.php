<?php
// Start session
session_start();

// Check if user is authenticated
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once 'db.php';

// Fetch stats from database
$consultants_count = $db->query("SELECT COUNT(*) FROM consultants")->fetchColumn();
$clients_count = $db->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$sessions_count = $db->query("SELECT COUNT(*) FROM sessions")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة لتبادل الخبرات والاستشارة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(7.5px);
            -webkit-backdrop-filter: blur(7.5px);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
    </style>
</head>
<body class="bg-blue-500 h-screen">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between items-center">
            <h1 class="text-3xl text-white font-bold">مرحباً!</h1>
            <button onclick="logout()" class="bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded">
                تسجيل الخروج
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
            <div class="glass p-4">
                <h2 class="text-xl text-white font-bold">عدد المستشارين</h2>
                <p id="consultants-count" class="text-3xl text-white font-bold"></p>
            </div>
            <div class="glass p-4">
                <h2 class="text-xl text-white font-bold">عدد العملاء</h2>
                <p id="clients-count" class="text-3xl text-white font-bold"></p>
            </div>
            <div class="glass p-4">
                <h2 class="text-xl text-white font-bold">عدد الجلسات</h2>
                <p id="sessions-count" class="text-3xl text-white font-bold"></p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
            <a href="consultants.php" class="glass p-4 text-center">
                <h2 class="text-xl text-white font-bold">إدارة المستشارين</h2>
            </a>
            <a href="clients.php" class="glass p-4 text-center">
                <h2 class="text-xl text-white font-bold">إدارة العملاء</h2>
            </a>
            <a href="sessions.php" class="glass p-4 text-center">
                <h2 class="text-xl text-white font-bold">إدارة الجلسات</h2>
            </a>
        </div>
    </div>

    <script>
        // Fetch stats from backend API
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('consultants-count').innerText = data.consultants_count;
                document.getElementById('clients-count').innerText = data.clients_count;
                document.getElementById('sessions-count').innerText = data.sessions_count;
            });

        // Logout function
        function logout() {
            fetch('api/logout.php')
                .then(() => window.location.href = 'login.php');
        }
    </script>
</body>
</html>