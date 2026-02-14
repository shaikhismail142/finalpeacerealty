<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../property-listing.php");
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    header("Location: ../property-listing.php");
    exit;
}

// Fetch existing row for media management.
$existingRes = mysqli_query($conn, "SELECT property_photos, property_video FROM properties WHERE id = $id");
$existing = $existingRes ? mysqli_fetch_assoc($existingRes) : null;
if (!$existing) {
    header("Location: ../property-listing.php?error=notfound");
    exit;
}

function esc(mysqli $conn, string $k): string {
    return mysqli_real_escape_string($conn, trim((string)$k));
}

$transaction_type  = esc($conn, $_POST['transaction_type'] ?? '');
$property_category = esc($conn, $_POST['property_category'] ?? '');
$property_type     = esc($conn, $_POST['property_type'] ?? '');
$phone             = esc($conn, $_POST['phone'] ?? '');
$city              = esc($conn, $_POST['city'] ?? '');
$locality          = esc($conn, $_POST['locality'] ?? '');

$bedrooms    = isset($_POST['bedrooms']) ? (int)$_POST['bedrooms'] : 0;
$bathrooms   = isset($_POST['bathrooms']) ? (int)$_POST['bathrooms'] : 0;
$carpet_area = isset($_POST['carpet_area']) ? (int)$_POST['carpet_area'] : 0;
$carpet_unit = esc($conn, $_POST['carpet_unit'] ?? 'sqft');

$expected_price = esc($conn, $_POST['expected_price'] ?? '');
$availability   = esc($conn, $_POST['availability'] ?? '');
$ownership      = esc($conn, $_POST['ownership'] ?? '');
$description    = esc($conn, $_POST['description'] ?? '');

$upload_dir = __DIR__ . '/../uploads/properties/';
if (!file_exists($upload_dir)) {
    @mkdir($upload_dir, 0755, true);
}

// Helpers
function cleanStoredFile(string $s): string {
    $s = trim($s);
    $s = preg_replace('#^/?(admin/)?uploads/properties/#', '', $s);
    return basename($s);
}

function safeUnlink(string $dir, string $file): void {
    $file = basename($file);
    if ($file === '') return;
    $path = rtrim($dir, '/').'/'.$file;
    if (is_file($path)) {
        @unlink($path);
    }
}

// Existing media
$existingPhotos = [];
if (!empty($existing['property_photos'])) {
    $existingPhotos = array_values(array_filter(array_map('cleanStoredFile', explode(',', (string)$existing['property_photos']))));
}
$existingVideo = '';
if (!empty($existing['property_video'])) {
    $existingVideo = cleanStoredFile((string)$existing['property_video']);
}

// Remove video (checkbox)
if (!empty($_POST['remove_video']) && $existingVideo !== '') {
    safeUnlink($upload_dir, $existingVideo);
    $existingVideo = '';
}

// Upload/replace video
$newVideo = null;
if (isset($_FILES['property_video']) && $_FILES['property_video']['error'] === UPLOAD_ERR_OK) {
    $file_size = (int)$_FILES['property_video']['size'];
    $max_size = 80 * 1024 * 1024;
    if ($file_size <= $max_size) {
        $ext = strtolower(pathinfo($_FILES['property_video']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['mp4', 'mov', 'avi', 'wmv', 'webm', 'flv', 'mkv'];
        if (in_array($ext, $allowed_extensions, true)) {
            $video_filename = 'video_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            $video_target_path = $upload_dir . $video_filename;
            if (move_uploaded_file($_FILES['property_video']['tmp_name'], $video_target_path)) {
                chmod($video_target_path, 0644);
                $newVideo = $video_filename;
            }
        }
    }
}

if ($newVideo !== null) {
    if ($existingVideo !== '') {
        safeUnlink($upload_dir, $existingVideo);
    }
    $existingVideo = $newVideo;
}

// Upload photos (append or replace)
$replacePhotos = !empty($_POST['replace_photos']);
$newPhotos = [];
if (isset($_FILES['property_photos']) && is_array($_FILES['property_photos']['name'])) {
    $count = count($_FILES['property_photos']['name']);
    $max_photos = 7;

    for ($i = 0; $i < $count; $i++) {
        if (empty($_FILES['property_photos']['name'][$i])) continue;
        if ($_FILES['property_photos']['error'][$i] !== UPLOAD_ERR_OK) continue;

        $file_size = (int)$_FILES['property_photos']['size'][$i];
        if ($file_size > 10 * 1024 * 1024) continue;

        $ext = strtolower(pathinfo($_FILES['property_photos']['name'][$i], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $allowed_extensions, true)) continue;

        $photo_filename = 'property_' . time() . '_' . $i . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $photo_target_path = $upload_dir . $photo_filename;
        if (move_uploaded_file($_FILES['property_photos']['tmp_name'][$i], $photo_target_path)) {
            chmod($photo_target_path, 0644);
            $newPhotos[] = $photo_filename;
        }

        if (count($newPhotos) >= $max_photos) break;
    }
}

if (count($newPhotos)) {
    if ($replacePhotos) {
        foreach ($existingPhotos as $p) {
            safeUnlink($upload_dir, $p);
        }
        $existingPhotos = $newPhotos;
    } else {
        $merged = array_values(array_unique(array_merge($existingPhotos, $newPhotos)));
        $existingPhotos = array_slice($merged, 0, 7);
    }
}

$property_photos = mysqli_real_escape_string($conn, implode(',', $existingPhotos));
$property_video  = mysqli_real_escape_string($conn, $existingVideo);

// Update
$sql = "UPDATE properties SET
    transaction_type = ?,
    property_category = ?,
    property_type = ?,
    phone = ?,
    city = ?,
    locality = ?,
    bedrooms = ?,
    bathrooms = ?,
    carpet_area = ?,
    carpet_unit = ?,
    expected_price = ?,
    availability = ?,
    ownership = ?,
    description = ?,
    property_video = ?,
    property_photos = ?
WHERE id = ?";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    header("Location: ../property-edit.php?id=$id&error=1");
    exit;
}

$stmt->bind_param(
    "ssssssiiissssssssi",
    $transaction_type,
    $property_category,
    $property_type,
    $phone,
    $city,
    $locality,
    $bedrooms,
    $bathrooms,
    $carpet_area,
    $carpet_unit,
    $expected_price,
    $availability,
    $ownership,
    $description,
    $property_video,
    $property_photos,
    $id
);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: ../property-edit.php?id=$id&success=1");
    exit;
}

$stmt->close();
header("Location: ../property-edit.php?id=$id&error=1");
exit;

