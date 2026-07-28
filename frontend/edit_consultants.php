**edit_consultants.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get consultant ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$consultant = json_decode(file_get_contents('../backend/consultants.php?id=' . $id), true);

// Check if consultant exists
if (empty($consultant)) {
    echo 'Consultant not found';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit Consultant';
$mod_slug = 'consultants';

// Include header and navigation
include 'header.php';
?>

<div class="container mx-auto p-4 pt-6">
    <h1 class="text-3xl font-bold mb-4"><?= $page_title ?></h1>
    <form id="consultant-form" class="bg-white p-8 rounded shadow-md">
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" value="<?= $consultant['name'] ?>">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" value="<?= $consultant['email'] ?>">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                <input type="tel" id="phone" name="phone" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" value="<?= $consultant['phone'] ?>">
            </div>
            <div>
                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                <textarea id="address" name="address" class="block w-full p-2 mt-1 text-sm text-gray-700 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"><?= $consultant['address'] ?></textarea>
            </div>
        </div>
        <button type="submit" class="bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded">Update Consultant</button>
    </form>
</div>

<script>
    // Fetch existing record details via GET
    fetch('../backend/consultants.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
            document.getElementById('phone').value = data.phone;
            document.getElementById('address').value = data.address;
        })
        .catch(error => console.error(error));

    // Submit form via AJAX PUT request
    document.getElementById('consultant-form').addEventListener('submit', event => {
        event.preventDefault();
        const formData = new FormData(event.target);
        fetch('../backend/consultants.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_' + '<?= $mod_slug ?>' + '.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/consultants.php**

<?php
// Check if consultant ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'Consultant ID not set'));
    exit;
}

// Get consultant ID
$id = $_GET['id'];

// Fetch consultant details from database
$consultant = getConsultant($id);

// Output consultant details as JSON
echo json_encode($consultant);

// Function to get consultant details from database
function getConsultant($id) {
    // Connect to database
    $db = new PDO('mysql:host=localhost;dbname=database', 'username', 'password');

    // Prepare and execute query
    $stmt = $db->prepare('SELECT * FROM consultants WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Fetch consultant details
    $consultant = $stmt->fetch();

    // Close database connection
    $db = null;

    return $consultant;
}
?>


**backend/consultants.php (update)**

<?php
// Check if consultant ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'Consultant ID not set'));
    exit;
}

// Check if consultant ID is set in PUT request
if (!isset($_POST['id'])) {
    echo json_encode(array('error' => 'Consultant ID not set in PUT request'));
    exit;
}

// Get consultant ID
$id = $_GET['id'];

// Update consultant details in database
updateConsultant($id, $_POST);

// Output success message as JSON
echo json_encode(array('success' => true));

// Function to update consultant details in database
function updateConsultant($id, $data) {
    // Connect to database
    $db = new PDO('mysql:host=localhost;dbname=database', 'username', 'password');

    // Prepare and execute query
    $stmt = $db->prepare('UPDATE consultants SET name = :name, email = :email, phone = :phone, address = :address WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':email', $data['email']);
    $stmt->bindParam(':phone', $data['phone']);
    $stmt->bindParam(':address', $data['address']);
    $stmt->execute();

    // Close database connection
    $db = null;
}
?>