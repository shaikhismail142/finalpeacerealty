<?php
// Keep errors out of HTML output in production.
ini_set('display_errors', 0);
error_reporting(E_ALL);

include __DIR__ . '/admin/config/db.php'; // adjust path if needed

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1️⃣ Get & sanitize form data
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // 2️⃣ FIX textarea newline issue (\r\n problem)
    $message = trim(str_replace(array("\r", "\n"), "\n", $message));
    $message = preg_replace("/\n{3,}/", "\n\n", $message); // avoid extra blank lines

    // 3️⃣ Save to database
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);

    if (!$stmt->execute()) {
        die("DB Error: " . $stmt->error);
    }
    $stmt->close();

    // 4️⃣ WhatsApp number (without +)
    $whatsapp_number = "918999986904";

    // 5️⃣ Human-sounding WhatsApp message
    $whatsapp_message =
        "Hello, my name is $name.\n\n" .
        "I'm reaching out through your website.\n\n" .
        "My contact number is $phone and my email is $email.\n\n" .
        (!empty($subject) ? "Subject: $subject\n\n" : "") .
        $message;

    // 6️⃣ Redirect to WhatsApp
    header("Location: https://wa.me/$whatsapp_number?text=" . urlencode($whatsapp_message));
    exit();
}
?>
