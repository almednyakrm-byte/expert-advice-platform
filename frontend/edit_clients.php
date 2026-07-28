**edit_clients.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get client ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$client_data = json_decode(file_get_contents('../backend/clients.php?id=' . $id), true);

// Check if client data exists
if (empty($client_data)) {
    echo 'Error: Client not found.';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit Client';
$mod_slug = 'clients';

// Include header and navigation
include '../includes/header.php';
include '../includes/navigation.php';
?>

<!-- Main content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8">
        <h2 class="text-lg font-bold text-blue-500 mb-4"><?= $page_title ?></h2>
        <form id="edit-client-form" class="space-y-4">
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="name">Name</label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="name" type="text" value="<?= $client_data['name'] ?>">
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="email">Email</label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="email" type="email" value="<?= $client_data['email'] ?>">
                </div>
            </div>
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="phone">Phone</label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="phone" type="tel" value="<?= $client_data['phone'] ?>">
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="address">Address</label>
                    <textarea class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="address" rows="4"><?= $client_data['address'] ?></textarea>
                </div>
            </div>
            <button type="submit" class="bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded">Update Client</button>
        </form>
    </div>
</div>

<!-- JavaScript code -->
<script>
    // Fetch existing record details via GET
    fetch('../backend/clients.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
            document.getElementById('phone').value = data.phone;
            document.getElementById('address').value = data.address;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-client-form').addEventListener('submit', event => {
        event.preventDefault();

        // Send AJAX PUT request
        fetch('../backend/clients.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: <?= $id ?>,
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                address: document.getElementById('address').value
            })
        })
            .then(response => response.json())
            .then(data => {
                // Redirect to list page
                window.location.href = 'list_' + <?= $mod_slug ?> + '.php';
            })
            .catch(error => console.error(error));
    });
</script>

<!-- Include footer -->
<?php include '../includes/footer.php'; ?>


**clients.php (backend)**

<?php
// Check if client ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'Client ID not set'));
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    echo json_encode(array('error' => 'Connection failed'));
    exit;
}

// Get client data
$client_id = $_GET['id'];
$client_data = $conn->query("SELECT * FROM clients WHERE id = '$client_id'")->fetch_assoc();

// Check if client exists
if (empty($client_data)) {
    echo json_encode(array('error' => 'Client not found'));
    exit;
}

// Close database connection
$conn->close();

// Output client data
echo json_encode($client_data);


**update_client.php (backend)**

<?php
// Check if client ID is set
if (!isset($_POST['id'])) {
    echo json_encode(array('error' => 'Client ID not set'));
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    echo json_encode(array('error' => 'Connection failed'));
    exit;
}

// Update client data
$client_id = $_POST['id'];
$client_data = array(
    'name' => $_POST['name'],
    'email' => $_POST['email'],
    'phone' => $_POST['phone'],
    'address' => $_POST['address']
);
$conn->query("UPDATE clients SET name = '" . $client_data['name'] . "', email = '" . $client_data['email'] . "', phone = '" . $client_data['phone'] . "', address = '" . $client_data['address'] . "' WHERE id = '$client_id'");

// Check if update was successful
if ($conn->affected_rows > 0) {
    echo json_encode(array('success' => 'Client updated successfully'));
} else {
    echo json_encode(array('error' => 'Update failed'));
}

// Close database connection
$conn->close();