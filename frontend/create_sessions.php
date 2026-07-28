**create_sessions.php**

<?php
// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate session data
    $requiredFields = ['title', 'description', 'start_date', 'end_date', 'location'];
    $errors = [];

    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            $errors[] = $field . ' is required';
        }
    }

    if (empty($errors)) {
        // Create a new session record
        $title = $_POST['title'];
        $description = $_POST['description'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        $location = $_POST['location'];

        // Insert data into database (assuming a database connection is established)
        $sql = "INSERT INTO sessions (title, description, start_date, end_date, location) VALUES ('$title', '$description', '$start_date', '$end_date', '$location')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            // Redirect back to list_{mod_slug}.php
            header('Location: list_sessions.php');
            exit;
        } else {
            $errors[] = 'Failed to create session';
        }
    } else {
        // Display validation errors
        $errors = implode('<br>', $errors);
    }
}

// Include the form
include 'create_sessions_form.php';
?>


**create_sessions_form.php**

<?php
// Define the form fields
$fields = [
    'title' => [
        'label' => 'Session Title',
        'type' => 'text',
        'placeholder' => 'Enter session title',
        'required' => true
    ],
    'description' => [
        'label' => 'Session Description',
        'type' => 'textarea',
        'placeholder' => 'Enter session description',
        'required' => true
    ],
    'start_date' => [
        'label' => 'Start Date',
        'type' => 'date',
        'placeholder' => 'Select start date',
        'required' => true
    ],
    'end_date' => [
        'label' => 'End Date',
        'type' => 'date',
        'placeholder' => 'Select end date',
        'required' => true
    ],
    'location' => [
        'label' => 'Location',
        'type' => 'text',
        'placeholder' => 'Enter location',
        'required' => true
    ]
];

// Display the form
?>
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-blue-500 mb-4">Create New Session</h2>
    <form id="create-session-form" method="post">
        <?php foreach ($fields as $field => $properties) : ?>
            <div class="mb-4">
                <label for="<?= $field ?>" class="block text-sm font-bold text-gray-700"><?= $properties['label'] ?></label>
                <input type="<?= $properties['type'] ?>" id="<?= $field ?>" name="<?= $field ?>" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" placeholder="<?= $properties['placeholder'] ?>" required>
                <?php if ($properties['required']) : ?>
                    <span class="text-red-500">*</span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded">Create Session</button>
    </form>
</div>

<script>
    // Submit the form via AJAX
    document.getElementById('create-session-form').addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(this);
        fetch('../backend/sessions.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'list_sessions.php';
            } else {
                console.error(data.error);
            }
        })
        .catch(error => console.error(error));
    });
</script>


**sessions.php (backend)**

<?php
// Handle form data submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate session data
    $requiredFields = ['title', 'description', 'start_date', 'end_date', 'location'];
    $errors = [];

    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            $errors[] = $field . ' is required';
        }
    }

    if (empty($errors)) {
        // Create a new session record
        $title = $_POST['title'];
        $description = $_POST['description'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        $location = $_POST['location'];

        // Insert data into database (assuming a database connection is established)
        $sql = "INSERT INTO sessions (title, description, start_date, end_date, location) VALUES ('$title', '$description', '$start_date', '$end_date', '$location')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            // Return success response
            echo json_encode(['success' => true]);
            exit;
        } else {
            // Return error response
            echo json_encode(['error' => 'Failed to create session']);
            exit;
        }
    } else {
        // Return error response
        echo json_encode(['error' => implode('<br>', $errors)]);
        exit;
    }
}
?>