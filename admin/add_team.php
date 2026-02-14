<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

ini_set('display_errors', 0);
error_reporting(E_ALL);

include 'config/db.php';

if (isset($_POST['submit'])) {

    $full_name   = mysqli_real_escape_string($conn, $_POST['full_name']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $phone       = mysqli_real_escape_string($conn, $_POST['phone']);

    // PHOTO UPLOAD
    $photo_name = "";

    if (!empty($_FILES['photo']['name'])) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($ext, $allowed, true)) {
            $photo_name = 'team_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            @mkdir("uploads/team/", 0755, true);
            move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/team/" . $photo_name);
        }
    }

    $sql = "INSERT INTO team_members 
            (full_name, designation, email, phone, photo)
            VALUES 
            ('$full_name', '$designation', '$email', '$phone', '$photo_name')";

    if (!mysqli_query($conn, $sql)) {
        die("Database Error: " . mysqli_error($conn));
    }

    echo "<script>
        alert('Team member added successfully!');
        window.location.href='team_list.php';
    </script>";
    exit();
}
?>
