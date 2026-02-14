<?php
require_once __DIR__ . '/lib/money.php';
// Keep errors out of HTML output in production.
ini_set('display_errors', 0);
error_reporting(E_ALL);

include __DIR__ . '/admin/config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1️⃣ Form Data
    $property_id = (int)$_POST['property_id'];
    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $phone  = mysqli_real_escape_string($conn, $_POST['phone']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // 2️⃣ Fetch Property Main Details
    $property_sql = "SELECT 
                        transaction_type, 
                        property_type, 
                        city, 
                        locality, 
                        expected_price 
                     FROM properties 
                     WHERE id = $property_id";

    $property_result = mysqli_query($conn, $property_sql);

    if (!$property_result || mysqli_num_rows($property_result) == 0) {
        die("Invalid Property ID");
    }

    $property = mysqli_fetch_assoc($property_result);

    // Create property summary
    $property_summary = $property['property_type'] . " for " .
                        $property['transaction_type'] . ", " .
                        $property['locality'] . ", " .
                        $property['city'] . " | Price: ₹" .
                        format_inr_compact($property['expected_price']);


    // 3️⃣ Save Enquiry in Database
    $stmt = $conn->prepare("INSERT INTO enquiries (property_id, property_summary, name, email, phone, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $property_id, $property_summary, $name, $email, $phone, $message);

    if (!$stmt->execute()) {
        die("DB Error: " . $stmt->error);
    }
    $stmt->close();

    // 4️⃣ WhatsApp Message
    $whatsapp_number = "918999986904";

    $whatsapp_message =
        "🏡 *New Property Enquiry*\n\n" .
        "*Property:* $property_summary\n\n" .
        "*Name:* $name\n" .
        "*Phone:* $phone\n" .
        "*Email:* $email\n\n" .
        "*Message:* $message";

    // 5️⃣ Redirect to WhatsApp
    header("Location: https://wa.me/$whatsapp_number?text=" . urlencode($whatsapp_message));
    exit();
}
?>
