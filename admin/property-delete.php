<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require_once "config/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: property-listing.php?error=invalid");
    exit;
}

$id = (int) $_GET['id'];
if ($id <= 0) {
    header("Location: property-listing.php?error=invalid");
    exit;
}

/* OPTIONAL: delete images from server */
$stmt = $conn->prepare("SELECT property_photos, property_video FROM properties WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$get = $stmt->get_result();
$data = $get ? $get->fetch_assoc() : null;
$stmt->close();

if ($data) {
    $upload_dir = "uploads/properties/";

    if (!empty($data['property_photos'])) {
        foreach (explode(',', $data['property_photos']) as $img) {
            $img = basename(trim($img));
            if ($img === '') continue;
            $path = $upload_dir . $img;
            if (file_exists($path)) unlink($path);
        }
    }

    if (!empty($data['property_video'])) {
        $v = basename(trim((string)$data['property_video']));
        $v = preg_replace('#^/?(admin/)?uploads/properties/#', '', $v);
        $v = basename($v);
        $vpath = $upload_dir . $v;
        if (file_exists($vpath)) unlink($vpath);
    }
}

/* DELETE RECORD */
$stmt = $conn->prepare("DELETE FROM properties WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: property-listing.php");
exit;
