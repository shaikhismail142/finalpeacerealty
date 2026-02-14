<?php
header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once __DIR__ . '/../config/db.php';

try {
    // Get all properties ordered by most recent first
    $sql = "SELECT * FROM properties ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $properties = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $properties[] = $row;
        }
        
        echo json_encode([
            'success' => true,
            'properties' => $properties,
            'count' => count($properties)
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'properties' => [],
            'count' => 0,
            'message' => 'No properties found'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
