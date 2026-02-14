<?php
error_reporting(E_ALL);
// Don't leak stack traces/paths in HTML output.
ini_set('display_errors', 0);

// ADD THIS DEBUG CODE
error_log("=== UPLOAD DEBUG ===");
error_log("POST data: " . print_r($_POST, true));
error_log("FILES data: " . print_r($_FILES, true));

if (isset($_FILES['property_video'])) {
    error_log("Video file detected!");
    error_log("Video name: " . $_FILES['property_video']['name']);
    error_log("Video error code: " . $_FILES['property_video']['error']);
    error_log("Video size: " . $_FILES['property_video']['size']);
} else {
    error_log("⚠️ NO VIDEO FILE IN REQUEST!");
}
error_log("=== END DEBUG ===");

// Database connection
require_once __DIR__ . '/conn_db.php';

// Check if POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method');
}

// Helper functions
function getPost($key, $default = '') {
    return isset($_POST[$key]) && $_POST[$key] !== '' ? trim($_POST[$key]) : $default;
}

function getPostArray($key) {
    return isset($_POST[$key]) && is_array($_POST[$key]) ? $_POST[$key] : [];
}

try {
    // === BASIC DETAILS ===
    $transaction_type = mysqli_real_escape_string($conn, getPost('transaction_type'));
    $property_category = mysqli_real_escape_string($conn, getPost('property_category'));
    $property_type = mysqli_real_escape_string($conn, getPost('property_type'));
    $phone = mysqli_real_escape_string($conn, getPost('phone'));
    
    // === LOCATION DETAILS ===
    $city = mysqli_real_escape_string($conn, getPost('city'));
    $locality = mysqli_real_escape_string($conn, getPost('locality'));
    $sub_locality = mysqli_real_escape_string($conn, getPost('sub_locality'));
    $society = mysqli_real_escape_string($conn, getPost('society'));
    $house_no = mysqli_real_escape_string($conn, getPost('house_no'));
    
    // === PROPERTY PROFILE ===
    $bedrooms = intval(getPost('bedrooms', 0));
    $bathrooms = intval(getPost('bathrooms', 0));
    $balconies = mysqli_real_escape_string($conn, getPost('balconies', '0'));
    $carpet_area = intval(getPost('carpet_area', 0));
    $carpet_unit = mysqli_real_escape_string($conn, getPost('carpet_unit', 'sqft'));
    $furnishing = mysqli_real_escape_string($conn, getPost('furnishing'));
    $covered_parking = intval(getPost('covered_parking', 0));
    $open_parking = intval(getPost('open_parking', 0));
    $total_floors = intval(getPost('total_floors', 0));
    $property_floor = mysqli_real_escape_string($conn, getPost('property_floor'));
    $availability = mysqli_real_escape_string($conn, getPost('availability'));
    
    // === PRICING & OTHERS ===
    // FIXED: Allow price in text format like "1Cr - 4Cr" or "50L - 1Cr"
    $ownership = mysqli_real_escape_string($conn, getPost('ownership'));
    $expected_price = mysqli_real_escape_string($conn, getPost('expected_price')); // Changed from intval to string
    $price_per_sqft = intval(getPost('price_per_sqft', 0));
    $all_inclusive = isset($_POST['all_inclusive']) ? 1 : 0;
    $tax_excluded = isset($_POST['tax_excluded']) ? 1 : 0;
    $negotiable = isset($_POST['negotiable']) ? 1 : 0;
    $brokerage = mysqli_real_escape_string($conn, getPost('brokerage'));
    $description = mysqli_real_escape_string($conn, getPost('description'));
    
    // === AMENITIES ===
    $power_backup = mysqli_real_escape_string($conn, getPost('power_backup'));
    $property_facing = mysqli_real_escape_string($conn, getPost('property_facing'));
    $type_of_flooring = mysqli_real_escape_string($conn, getPost('type_of_flooring'));
    $width_of_facing_road = intval(getPost('width_of_facing_road', 0));
    
    // Process array fields
    $other_rooms_arr = getPostArray('other_rooms');
    $other_rooms = mysqli_real_escape_string($conn, !empty($other_rooms_arr) ? implode(',', $other_rooms_arr) : '');
    
    $amenities_arr = getPostArray('amenities');
    $amenities = mysqli_real_escape_string($conn, !empty($amenities_arr) ? implode(',', $amenities_arr) : '');
    
    $features_arr = getPostArray('features');
    $features = mysqli_real_escape_string($conn, !empty($features_arr) ? implode(',', $features_arr) : '');
    
    $other_features_arr = getPostArray('other_features');
    $other_features = mysqli_real_escape_string($conn, !empty($other_features_arr) ? implode(',', $other_features_arr) : '');
    
    $local_advantages_arr = getPostArray('location_advantages');
    $local_advantages = mysqli_real_escape_string($conn, !empty($local_advantages_arr) ? implode(',', $local_advantages_arr) : '');
    
    // === FILE UPLOADS ===
    $property_photos = '';
    $property_video = '';
    
    // FIXED: Corrected upload directory path
    $upload_dir = __DIR__ . '/../uploads/properties/';
    
    // Create directory if it doesn't exist
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
        chmod($upload_dir, 0777);
    }
    
    // === HANDLE PROPERTY VIDEO UPLOAD ===
$property_video = ''; // default empty

if (isset($_FILES['property_video']) && $_FILES['property_video']['error'] === UPLOAD_ERR_OK) {
    
    error_log("Video upload detected: " . $_FILES['property_video']['name']);
    
    $file_size = $_FILES['property_video']['size'];
    $max_size = 80 * 1024 * 1024; // 80MB

    if ($file_size > $max_size) {
        throw new Exception("Video size exceeds 80MB limit");
    }

    $ext = strtolower(pathinfo($_FILES['property_video']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['mp4', 'mov', 'avi', 'wmv', 'webm', 'flv', 'mkv'];

    if (!in_array($ext, $allowed_extensions)) {
        throw new Exception("Invalid video format. Allowed: MP4, MOV, AVI, WMV, WEBM, FLV, MKV");
    }

    $video_filename = 'video_' . time() . '_' . uniqid() . '.' . $ext;
    $video_target_path = $upload_dir . $video_filename;

    if (!move_uploaded_file($_FILES['property_video']['tmp_name'], $video_target_path)) {
        throw new Exception("Failed to move uploaded video");
    }

    chmod($video_target_path, 0644);

    // Store the filename only (photos do the same). The frontend builds the URL.
    $property_video = mysqli_real_escape_string($conn, $video_filename);

    error_log("✅ Video saved successfully: " . $property_video);
    
} else {
    // Log why video wasn't uploaded
    if (isset($_FILES['property_video'])) {
        error_log("Video upload error code: " . $_FILES['property_video']['error']);
    } else {
        error_log("No video file in request");
    }
}
    
    // Handle multiple photos
    if (isset($_FILES['property_photos']) && is_array($_FILES['property_photos']['name'])) {
        $uploaded_photos = [];
        $count = count($_FILES['property_photos']['name']);
        $max_photos = 7; // Maximum 7 photos allowed
        
        // Limit to max photos
        $count = min($count, $max_photos);
        
        for ($i = 0; $i < $count; $i++) {
            if (!empty($_FILES['property_photos']['name'][$i]) && $_FILES['property_photos']['error'][$i] == 0) {
                $file_size = $_FILES['property_photos']['size'][$i];
                $max_size = 10 * 1024 * 1024; // 10MB
                
                // Check file size
                if ($file_size > $max_size) {
                    continue; // Skip files larger than 10MB
                }
                
                $ext = strtolower(pathinfo($_FILES['property_photos']['name'][$i], PATHINFO_EXTENSION));
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                if (in_array($ext, $allowed_extensions)) {
                    // Generate unique filename
                    $photo_filename = 'property_' . time() . '_' . $i . '_' . uniqid() . '.' . $ext;
                    $photo_target_path = $upload_dir . $photo_filename;
                    
                    if (move_uploaded_file($_FILES['property_photos']['tmp_name'][$i], $photo_target_path)) {
                        chmod($photo_target_path, 0644);
                        $uploaded_photos[] = $photo_filename;
                    }
                }
            }
        }
        
        if (!empty($uploaded_photos)) {
            $property_photos = mysqli_real_escape_string($conn, implode(',', $uploaded_photos));
        }
    }
    
    // Debug output before insert
    error_log("Property Video: " . $property_video);
    error_log("Property Photos: " . $property_photos);
    error_log("Expected Price: " . $expected_price);
    
    // === INSERT INTO DATABASE ===
    $sql = "INSERT INTO properties (
        transaction_type, property_category, property_type, phone,
        city, locality, sub_locality, society, house_no,
        bedrooms, bathrooms, balconies, carpet_area, carpet_unit,
        other_rooms, furnishing, covered_parking, open_parking,
        total_floors, property_floor, availability,
        property_video, property_photos,
        ownership, expected_price, price_per_sqft,
        all_inclusive, tax_excluded, negotiable, brokerage, description,
        amenities, features, other_features,
        power_backup, property_facing, type_of_flooring,
        width_of_facing_road, local_advantages
    ) VALUES (
        '$transaction_type', '$property_category', '$property_type', '$phone',
        '$city', '$locality', '$sub_locality', '$society', '$house_no',
        $bedrooms, $bathrooms, '$balconies', $carpet_area, '$carpet_unit',
        '$other_rooms', '$furnishing', $covered_parking, $open_parking,
        $total_floors, '$property_floor', '$availability',
        '$property_video', '$property_photos',
        '$ownership', '$expected_price', $price_per_sqft,
        $all_inclusive, $tax_excluded, $negotiable, '$brokerage', '$description',
        '$amenities', '$features', '$other_features',
        '$power_backup', '$property_facing', '$type_of_flooring',
        $width_of_facing_road, '$local_advantages'
    )";
    
    if ($conn->query($sql) === TRUE) {
        $property_id = $conn->insert_id;
        
        // Count uploaded photos
        $photo_count = !empty($property_photos) ? count(explode(',', $property_photos)) : 0;
        $has_video = !empty($property_video);
        
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Success - Property Added</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
            <style>
                body { 
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    padding: 3rem 0;
                    min-height: 100vh;
                }
                .success-card { 
                    max-width: 900px; 
                    margin: 0 auto; 
                }
                .success-icon {
                    width: 80px;
                    height: 80px;
                    background: #28a745;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 2rem;
                    animation: scaleIn 0.5s ease-out;
                }
                @keyframes scaleIn {
                    from { transform: scale(0); }
                    to { transform: scale(1); }
                }
                .success-icon i {
                    font-size: 3rem;
                    color: white;
                }
                .stat-badge {
                    background: #f8f9fa;
                    border-radius: 10px;
                    padding: 1rem;
                    text-align: center;
                }
                .stat-badge .number {
                    font-size: 2rem;
                    font-weight: bold;
                    color: #667eea;
                }
                .stat-badge .label {
                    font-size: 0.85rem;
                    color: #6c757d;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="success-card">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-5">
                            <div class="success-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            
                            <h2 class="text-center mb-4">Property Successfully Added!</h2>
                            <p class="text-center text-muted mb-4">
                                Your property has been listed and is now visible to potential buyers.
                            </p>
                            
                            <div class="alert alert-info mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-info-circle-fill me-2" style="font-size: 1.5rem;"></i>
                                    <div>
                                        <strong>Property ID: #<?php echo $property_id; ?></strong><br>
                                        <small>Use this ID for future reference and tracking</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-4 mb-3">
                                    <div class="stat-badge">
                                        <div class="number"><?php echo $photo_count; ?></div>
                                        <div class="label">Photos Uploaded</div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="stat-badge">
                                        <div class="number"><?php echo $has_video ? '1' : '0'; ?></div>
                                        <div class="label">Video Uploaded</div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="stat-badge">
                                        <div class="number">100%</div>
                                        <div class="label">Form Completed</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card bg-light mb-4">
                                <div class="card-header bg-warning text-dark">
                                    <h5 class="mb-0"><i class="bi bi-house-fill me-2"></i> Property Summary</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <p class="mb-2"><strong><i class="bi bi-tag me-2"></i> Type:</strong> <?php echo ucfirst($transaction_type); ?></p>
                                            <p class="mb-2"><strong><i class="bi bi-building me-2"></i> Category:</strong> <?php echo $property_category; ?></p>
                                            <p class="mb-2"><strong><i class="bi bi-house-door me-2"></i> Property:</strong> <?php echo $property_type; ?></p>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <p class="mb-2"><strong><i class="bi bi-geo-alt me-2"></i> Location:</strong> <?php echo $locality . ', ' . $city; ?></p>
                                            <p class="mb-2"><strong><i class="bi bi-door-closed me-2"></i> Bedrooms:</strong> <?php echo $bedrooms; ?></p>
                                            <p class="mb-2"><strong><i class="bi bi-currency-rupee me-2"></i> Price:</strong> <?php echo htmlspecialchars($expected_price); ?></p>
                                        </div>
                                    </div>
                                    
                                    <?php if ($has_video): ?>
                                    <div class="alert alert-success mt-3">
                                        <i class="bi bi-camera-video-fill me-2"></i> <strong>Video uploaded successfully:</strong> <?php echo $property_video; ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($description)): ?>
                                    <div class="mt-3 pt-3 border-top">
                                        <p class="mb-1"><strong>Description:</strong></p>
                                        <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($description)); ?></p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <?php if ($photo_count < 5): ?>
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <strong>Tip:</strong> Properties with at least 5 photos get 3x more enquiries. 
                                Consider uploading more photos for better visibility!
                            </div>
                            <?php endif; ?>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                                <a href="../property-new.php" class="btn btn-primary btn-lg">
                                    <i class="bi bi-plus-circle me-2"></i>Add Another Property
                                </a>
                                <a href="../property-listing.php" class="btn btn-outline-secondary btn-lg">
                                    <i class="bi bi-list-ul me-2"></i>View All Properties
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
    } else {
        throw new Exception("Database Error: " . $conn->error);
    }
    
} catch (Exception $e) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
        <style>
            body { 
                background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
                padding: 3rem 0;
                min-height: 100vh;
            }
        </style>
    </head>
    <body>
        <div class="container mt-5">
            <div class="card shadow-lg border-0" style="max-width: 600px; margin: 0 auto;">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 4rem;"></i>
                    </div>
                    <h3 class="text-center mb-3">Oops! Something Went Wrong</h3>
                    <div class="alert alert-danger">
                        <strong>Error:</strong> <?php echo htmlspecialchars($e->getMessage()); ?>
                    </div>
                    <p class="text-center text-muted mb-4">
                        Don't worry! Your data is safe. Please try again or contact support if the problem persists.
                    </p>
                    <div class="d-grid gap-2">
                        <button onclick="history.back()" class="btn btn-primary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Go Back & Try Again
                        </button>
                        <a href="../property-new.php" class="btn btn-outline-secondary">
                            <i class="bi bi-house-add me-2"></i>Start Fresh
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
}

$conn->close();
?>
