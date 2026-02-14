<?php
header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once __DIR__ . '/../config/db.php';

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['ids']) || !is_array($input['ids'])) {
    echo json_encode(['success' => false, 'message' => 'Property IDs are required']);
    exit;
}

function cleanStoredFile(string $s): string {
    $s = trim($s);
    $s = preg_replace('#^/?(admin/)?uploads/properties/#', '', $s);
    return basename($s);
}

try {
    $ids = array_map('intval', $input['ids']);
    $ids = array_values(array_filter($ids, fn($i) => $i > 0));
    if (count($ids) === 0) {
        echo json_encode(['success' => false, 'message' => 'Valid property IDs are required']);
        exit;
    }

    $idsString = implode(',', $ids);
    
    // Get all properties to delete files
    $sql = "SELECT id, property_photos, property_video FROM properties WHERE id IN ($idsString)";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($property = mysqli_fetch_assoc($result)) {
            // Delete associated files
            if (!empty($property['property_photos'])) {
                $photos = explode(',', $property['property_photos']);
                foreach ($photos as $photo) {
                    $photoPath = '../uploads/properties/' . cleanStoredFile((string)$photo);
                    if (file_exists($photoPath)) {
                        unlink($photoPath);
                    }
                }
            }
            
            if (!empty($property['property_video'])) {
                $videoPath = '../uploads/properties/' . cleanStoredFile((string)$property['property_video']);
                if (file_exists($videoPath)) {
                    unlink($videoPath);
                }
            }
        }
    }
    
    // Delete properties from database
    $sql = "DELETE FROM properties WHERE id IN ($idsString)";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            'success' => true,
            'message' => count($ids) . ' properties deleted successfully',
            'deleted_count' => mysqli_affected_rows($conn)
        ]);
    } else {
        throw new Exception("Error deleting properties: " . mysqli_error($conn));
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
