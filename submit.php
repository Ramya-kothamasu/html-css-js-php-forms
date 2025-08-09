<?php
// Check if form submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data safely (sanitize input)
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $location = htmlspecialchars($_POST['location'] ?? '');
    $service = htmlspecialchars($_POST['service'] ?? '');
    $cars = htmlspecialchars($_POST['cars'] ?? '');
    $preferred_time = htmlspecialchars($_POST['preferred_time'] ?? '');
    $frequency = htmlspecialchars($_POST['frequency'] ?? '');
    $source = htmlspecialchars($_POST['source'] ?? '');
    $comment = htmlspecialchars($_POST['comment'] ?? '');

    // Handle file upload
    $fileStatus = "No file uploaded or upload error.";
    if (isset($_FILES['myfile']) && $_FILES['myfile']['error'] == 0) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true); // Create uploads dir if missing
        }
        $filePath = $uploadDir . basename($_FILES['myfile']['name']);
        if (move_uploaded_file($_FILES['myfile']['tmp_name'], $filePath)) {
            $fileStatus = "File uploaded successfully: " . htmlspecialchars($_FILES['myfile']['name']);
        } else {
            $fileStatus = "File upload failed.";
        }
    }

    // Display submitted data
    echo "<h2>Form Submitted Successfully</h2>";
    echo "Name: $name <br>";
    echo "Email: $email <br>";
    echo "Phone: $phone <br>";
    echo "Location: $location <br>";
    echo "Service: $service <br>";
    echo "Car: $cars <br>";
    echo "Preferred Time: $preferred_time <br>";
    echo "Frequency: $frequency <br>";
    echo "Source: $source <br>";
    echo "Comment: $comment <br>";
    echo $fileStatus;
} else {
    echo "Invalid request.";
}
