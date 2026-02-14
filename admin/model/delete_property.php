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

if (!isset($input['id'])) {
    echo json_encode(['success' => false, 'message' => 'Property ID is required']);
    exit;
}

function cleanStoredFile(string $s): string {
    $s = trim($s);
    $s = preg_replace('#^/?(admin/)?uploads/properties/#', '', $s);
    return basename($s);
}

try {
    $id = intval($input['id']);
    
    // First, get property details for cleanup (photos, videos)
    $stmt = $conn->prepare("SELECT property_photos, property_video FROM properties WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $property = $result->fetch_assoc();
        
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
    $stmt->close();
    
    // Delete property from database
    $stmt = $conn->prepare("DELETE FROM properties WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Property deleted successfully'
        ]);
    } else {
        throw new Exception("Error deleting property: " . $stmt->error);
    }
    $stmt->close();
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
