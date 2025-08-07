<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$successMessage = '';
$errorMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $host = "localhost";
    $db   = "codesatlas";
    $user = "Codesatlasadmin";
    $pass = "Codesatlasadmin@2025";

    // Get values from form
    $name    = $_POST['ClientName'] ?? '';
    $email   = $_POST['ClientEmail'] ?? '';
    $phone   = $_POST['ClientPhone'] ?? '';
    $subject = $_POST['ClientSubject'] ?? '';
    $message = $_POST['ClientMessage'] ?? '';

    try {
        // Connect to DB
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Use dynamic values with placeholders
        $stmt = $pdo->prepare("
            INSERT INTO  contact_us (name, email, phone, subject, message) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $email, $phone, $subject, $message]);

        // Redirect after successful submission to prevent resubmission on refresh
        header("Location:/contact" . $_SERVER['PHP_SELF'] . "?success=1");
        exit;
    } catch (PDOException $e) {
        $errorMessage = "Error: " . $e->getMessage();
    }
}

// Show success message if redirected
if (isset($_POST['success']) && $_POST['success'] == 1) {
    $successMessage = "Your message has been submitted successfully.";
}
?>
