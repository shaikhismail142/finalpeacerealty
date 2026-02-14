<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'error_log.txt');

// Include database configuration
require_once __DIR__ . '/db-config.php';

// Start session
session_start();

// Function to log errors
function logError($message) {
    $log_file = 'error_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($log_file, "[$timestamp] $message\n", FILE_APPEND);
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    logError("=== Form submission received ===");
    
    // Get database connection
    $conn = getDBConnection();
    logError("Database connection successful");
    
    // Sanitize and get form data
    $property_title = mysqli_real_escape_string($conn, trim($_POST['property_title']));
    $property_type = mysqli_real_escape_string($conn, trim($_POST['property_type']));
    $location = mysqli_real_escape_string($conn, trim($_POST['location']));
    $price = mysqli_real_escape_string($conn, trim($_POST['price']));
    $bedrooms = mysqli_real_escape_string($conn, trim($_POST['bedrooms'] ?? ''));
    $bathrooms = mysqli_real_escape_string($conn, trim($_POST['bathrooms'] ?? ''));
    $area_sqft = mysqli_real_escape_string($conn, trim($_POST['area_sqft'] ?? ''));
    $description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
    $owner_name = mysqli_real_escape_string($conn, trim($_POST['owner_name']));
    $owner_phone = mysqli_real_escape_string($conn, trim($_POST['owner_phone']));
    $owner_email = mysqli_real_escape_string($conn, trim($_POST['owner_email'] ?? ''));
    
    logError("Data received: Title=$property_title, Type=$property_type, Owner=$owner_name");
    
    // Validate required fields
    if (empty($property_title) || empty($property_type) || empty($location) || empty($price) || empty($owner_name) || empty($owner_phone)) {
        logError("Validation failed - missing required fields");
        header("Location: submit-property.php?error=" . urlencode("Please fill all required fields"));
        exit();
    }
    
    logError("All required fields validated");
    
    // Handle image uploads
    $uploaded_images = [];
    $upload_dir = 'uploads/properties/';
    
    // Create upload directory if it doesn't exist
    if (!is_dir($upload_dir)) {
        if (mkdir($upload_dir, 0755, true)) {
            logError("Upload directory created: $upload_dir");
        } else {
            logError("Failed to create upload directory");
        }
    }
    
    // Process uploaded files
    if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
        
        logError("Processing image uploads...");
        
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
        $max_file_size = 5 * 1024 * 1024; // 5MB
        $max_files = 5;
        
        $file_count = count($_FILES['images']['name']);
        logError("Number of files uploaded: $file_count");
        
        // Limit number of files
        if ($file_count > $max_files) {
            $file_count = $max_files;
        }
        
        for ($i = 0; $i < $file_count; $i++) {
            
            // Check if file was uploaded without errors
            if ($_FILES['images']['error'][$i] == 0) {
                
                $file_name = $_FILES['images']['name'][$i];
                $file_tmp = $_FILES['images']['tmp_name'][$i];
                $file_size = $_FILES['images']['size'][$i];
                $file_type = $_FILES['images']['type'][$i];
                
                // Validate file type
                if (!in_array($file_type, $allowed_types)) {
                    logError("Skipped file (invalid type): $file_name");
                    continue;
                }
                
                // Validate file size
                if ($file_size > $max_file_size) {
                    logError("Skipped file (too large): $file_name");
                    continue;
                }
                
                // Generate unique filename
                $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $new_filename = uniqid('property_', true) . '.' . $file_extension;
                $destination = $upload_dir . $new_filename;
                
                // Move uploaded file
                if (move_uploaded_file($file_tmp, $destination)) {
                    $uploaded_images[] = $new_filename;
                    logError("Image uploaded successfully: $new_filename");
                } else {
                    logError("Failed to upload: $file_name");
                }
            } else {
                logError("File upload error for file $i: " . $_FILES['images']['error'][$i]);
            }
        }
        
        logError("Total images uploaded: " . count($uploaded_images));
    } else {
        logError("No images uploaded");
    }
    
    // Convert images array to JSON string for database storage
    $images_json = !empty($uploaded_images) ? json_encode($uploaded_images) : NULL;
    
    // Prepare SQL statement - CORRECTED TABLE NAME
    $sql = "INSERT INTO submit_properties (
                property_title, 
                property_type, 
                location, 
                price, 
                bedrooms, 
                bathrooms, 
                area_sqft, 
                description, 
                owner_name, 
                owner_phone, 
                owner_email, 
                images, 
                created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    
    logError("Preparing SQL statement");
    
    // Prepare statement
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        logError("Prepare failed: " . $conn->error);
        header("Location: submit-property.php?error=" . urlencode("Database error: " . $conn->error));
        exit();
    }
    
    logError("SQL statement prepared successfully");
    
    // Bind parameters
    $stmt->bind_param(
        "ssssssssssss",
        $property_title,
        $property_type,
        $location,
        $price,
        $bedrooms,
        $bathrooms,
        $area_sqft,
        $description,
        $owner_name,
        $owner_phone,
        $owner_email,
        $images_json
    );
    
    logError("Parameters bound");
    
    // Execute statement
    if ($stmt->execute()) {
        // Success - redirect with success message
        $insert_id = $conn->insert_id;
        logError("✅ INSERT SUCCESSFUL! New ID: " . $insert_id);
        $stmt->close();
        $conn->close();
        header("Location: submit-property.php?success=1");
        exit();
    } else {
        // Error - redirect with error message
        $error_message = "Failed to submit property: " . $stmt->error;
        logError("❌ Execute failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        header("Location: submit-property.php?error=" . urlencode($error_message));
        exit();
    }
    
} else {
    logError("Non-POST request received, redirecting to form");
    // If accessed directly without POST, redirect to form
    header("Location: submit-property.php");
    exit();
}
?>
