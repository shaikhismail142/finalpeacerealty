<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: team_list.php?error=invalid");
    exit;
}

// get photo
$stmt = $conn->prepare("SELECT photo FROM team_members WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result ? $result->fetch_assoc() : null;
$stmt->close();

if ($row && !empty($row['photo'])) {
    @unlink("uploads/team/" . basename($row['photo']));
}

$stmt = $conn->prepare("DELETE FROM team_members WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: team_list.php");
exit();
?>
