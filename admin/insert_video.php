<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include "config/db.php"; // your DB connection

if (isset($_POST['submit'])) {

    $title = mysqli_real_escape_string($conn, $_POST['video_title']);
    $link  = mysqli_real_escape_string($conn, $_POST['youtube_link']);
    $desc  = mysqli_real_escape_string($conn, $_POST['short_description']);
    $status = $_POST['status'];

    // IMAGE UPLOAD
    $image_name = "";
    if (!empty($_FILES['cover_image']['name'])) {
        $tmp_name = $_FILES['cover_image']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($ext, $allowed, true)) {
            $image_name = 'cover_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            @mkdir("uploads/videos/", 0755, true);
            move_uploaded_file($tmp_name, "uploads/videos/" . $image_name);
        }
    }
$video_type = $_POST['video_type'];
$playlist_link = $_POST['playlist_link'] ?? null;


$sql = "INSERT INTO videos
(video_title, youtube_link, short_description, cover_image, status, video_type)
VALUES
('$title', '$link', '$desc', '$image_name', '$status', '$video_type')";
    // INSERT QUERY
    
    if (mysqli_query($conn, $sql)) {
header("Location: add_video.php?success=1");
exit();
} else {
header("Location: add_video.php?error=1");
exit();
}
}
?>
