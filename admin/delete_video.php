<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include "config/db.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: video_list.php?error=invalid");
    exit;
}

// get image name
$stmt = $conn->prepare("SELECT cover_image FROM videos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res ? $res->fetch_assoc() : null;
$stmt->close();

if ($row && !empty($row['cover_image'])) {
    $name = basename($row['cover_image']);
    @unlink("uploads/videos/" . $name);
}

// delete record
$stmt = $conn->prepare("DELETE FROM videos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: video_list.php?deleted=1");
exit();
?>
