<?php
// DIAGNOSTIC VERSION - Shows errors on screen
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Form Submission Diagnostic</h2>";
echo "<hr>";

// Check if POST
echo "<h3>1. Checking Request Method:</h3>";
echo "Method: " . $_SERVER['REQUEST_METHOD'] . "<br>";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("<p style='color:red;'>❌ Not a POST request. Form not submitted properly.</p>");
}
echo "<p style='color:green;'>✅ POST request received</p>";

// Check POST data
echo "<h3>2. POST Data Received:</h3>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

// Check if db-config.php exists
echo "<h3>3. Checking db-config.php:</h3>";
if (file_exists('db-config.php')) {
    echo "✅ db-config.php exists<br>";
    require_once 'db-config.php';
} else {
    die("❌ db-config.php NOT FOUND<br>");
}

// Try database connection
echo "<h3>4. Testing Database Connection:</h3>";
try {
    $conn = getDBConnection();
    echo "✅ Connected to database: " . $GLOBALS['db_name'] . "<br>";
} catch (Exception $e) {
    die("❌ Connection failed: " . $e->getMessage());
}

// Check if table exists
echo "<h3>5. Checking if table 'submit_properties' exists:</h3>";
$check_table = $conn->query("SHOW TABLES LIKE 'submit_properties'");
if ($check_table && $check_table->num_rows > 0) {
    echo "✅ Table exists<br>";
} else {
    die("❌ Table 'submit_properties' does NOT exist<br>");
}

// Get form data
echo "<h3>6. Getting Form Data:</h3>";
$property_title = mysqli_real_escape_string($conn, trim($_POST['property_title'] ?? ''));
$property_type = mysqli_real_escape_string($conn, trim($_POST['property_type'] ?? ''));
$location = mysqli_real_escape_string($conn, trim($_POST['location'] ?? ''));
$price = mysqli_real_escape_string($conn, trim($_POST['price'] ?? ''));
$bedrooms = mysqli_real_escape_string($conn, trim($_POST['bedrooms'] ?? ''));
$bathrooms = mysqli_real_escape_string($conn, trim($_POST['bathrooms'] ?? ''));
$area_sqft = mysqli_real_escape_string($conn, trim($_POST['area_sqft'] ?? ''));
$description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
$owner_name = mysqli_real_escape_string($conn, trim($_POST['owner_name'] ?? ''));
$owner_phone = mysqli_real_escape_string($conn, trim($_POST['owner_phone'] ?? ''));
$owner_email = mysqli_real_escape_string($conn, trim($_POST['owner_email'] ?? ''));

echo "Property Title: $property_title<br>";
echo "Property Type: $property_type<br>";
echo "Location: $location<br>";
echo "Price: $price<br>";
echo "Owner Name: $owner_name<br>";
echo "Owner Phone: $owner_phone<br>";

// Validate required fields
echo "<h3>7. Validating Required Fields:</h3>";
if (empty($property_title) || empty($property_type) || empty($location) || empty($price) || empty($owner_name) || empty($owner_phone)) {
    die("❌ Missing required fields!<br>");
}
echo "✅ All required fields present<br>";

// Handle images (simplified - just set to NULL for now)
$images_json = NULL;
echo "<h3>8. Images:</h3>";
echo "Setting images to NULL for this test<br>";

// Prepare SQL
echo "<h3>9. Preparing SQL:</h3>";
$sql = "INSERT INTO submit_properties (
    property_title, property_type, location, price, 
    bedrooms, bathrooms, area_sqft, description, 
    owner_name, owner_phone, owner_email, images, created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

echo "SQL Query prepared<br>";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("❌ Prepare failed: " . $conn->error);
}
echo "✅ Statement prepared successfully<br>";

// Bind parameters
echo "<h3>10. Binding Parameters:</h3>";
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
echo "✅ Parameters bound<br>";

// Execute
echo "<h3>11. Executing Insert:</h3>";
if ($stmt->execute()) {
    $insert_id = $conn->insert_id;
    echo "<h2 style='color:green;'>✅✅✅ SUCCESS! ✅✅✅</h2>";
    echo "Record inserted with ID: <strong>$insert_id</strong><br>";
    echo "<a href='submit-property.php'>Submit Another Property</a>";
} else {
    echo "<h2 style='color:red;'>❌ EXECUTION FAILED!</h2>";
    echo "Error: " . $stmt->error . "<br>";
    echo "MySQL Error Code: " . $conn->errno . "<br>";
}

$stmt->close();
$conn->close();
?>
