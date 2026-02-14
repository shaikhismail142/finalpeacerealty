<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit;
}

// Debug endpoint: avoid leaking data publicly.
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// Show what we received
echo "<h2>POST Data Received:</h2>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

echo "<h2>FILES Data Received:</h2>";
echo "<pre>";
print_r($_FILES);
echo "</pre>";

// Now proceed with the actual insertion
require_once "conn_db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

function clean($v) {
    return mysqli_real_escape_string($GLOBALS['conn'], trim($v));
}

/* BASIC */
$transaction_type  = clean($_POST['transaction_type'] ?? '');
$property_category = clean($_POST['property_category'] ?? '');
$property_type     = clean($_POST['property_type'] ?? '');
$phone             = clean($_POST['phone'] ?? '');

echo "<h3>Basic Details:</h3>";
echo "Transaction: $transaction_type<br>";
echo "Category: $property_category<br>";
echo "Type: $property_type<br>";
echo "Phone: $phone<br><br>";

/* LOCATION */
$city         = clean($_POST['city'] ?? '');
$locality     = clean($_POST['locality'] ?? '');
$sub_locality = clean($_POST['sub_locality'] ?? '');
$society      = clean($_POST['society'] ?? '');
$house_no     = clean($_POST['house_no'] ?? '');

echo "<h3>Location Details:</h3>";
echo "City: $city<br>";
echo "Locality: $locality<br><br>";

/* PROFILE */
$bedrooms        = (int)($_POST['bedrooms'] ?? 0);
$bathrooms       = (int)($_POST['bathrooms'] ?? 0);
$balconies       = clean($_POST['balconies'] ?? '');
$carpet_area     = (int)($_POST['carpet_area'] ?? 0);
$carpet_unit     = clean($_POST['carpet_unit'] ?? '');
$other_rooms     = clean($_POST['other_rooms'] ?? '');
$furnishing      = clean($_POST['furnishing'] ?? '');
$covered_parking = (int)($_POST['covered_parking'] ?? 0);
$open_parking    = (int)($_POST['open_parking'] ?? 0);
$total_floors    = (int)($_POST['total_floors'] ?? 0);
$property_floor  = clean($_POST['property_floor'] ?? '');
$availability    = clean($_POST['availability'] ?? '');

echo "<h3>Property Profile:</h3>";
echo "Bedrooms: $bedrooms<br>";
echo "Bathrooms: $bathrooms<br>";
echo "Carpet Area: $carpet_area $carpet_unit<br><br>";

/* MEDIA */
$video_path = '';

// Create upload directories if they don't exist
if (!file_exists('uploads/videos')) {
    mkdir('uploads/videos', 0777, true);
}
if (!file_exists('uploads/photos')) {
    mkdir('uploads/photos', 0777, true);
}

if (
    isset($_FILES['property_video']) &&
    $_FILES['property_video']['error'] === UPLOAD_ERR_OK
) {
    $video_name = time() . "_" . basename($_FILES['property_video']['name']);
    $video_path = "uploads/videos/" . $video_name;

    if (!move_uploaded_file($_FILES['property_video']['tmp_name'], $video_path)) {
        echo "❌ Video upload failed<br>";
    } else {
        echo "✅ Video uploaded: $video_path<br>";
    }
}

$photos = [];
if (!empty($_FILES['property_photos']['name'][0])) {
    foreach ($_FILES['property_photos']['tmp_name'] as $i => $tmp) {
        if ($_FILES['property_photos']['error'][$i] === UPLOAD_ERR_OK) {
            $photo_name = time() . "_" . basename($_FILES['property_photos']['name'][$i]);
            $path = "uploads/photos/" . $photo_name;

            if (!move_uploaded_file($tmp, $path)) {
                echo "❌ Photo $i upload failed<br>";
            } else {
                echo "✅ Photo $i uploaded: $path<br>";
                $photos[] = $path;
            }
        }
    }
}
$property_photos = clean(implode(',', $photos));

echo "<br>";

/* PRICING */
$ownership      = clean($_POST['ownership'] ?? '');
$expected_price = (int)($_POST['expected_price'] ?? 0);
$price_per_sqft = (int)($_POST['price_per_sqft'] ?? 0);
$all_inclusive  = isset($_POST['all_inclusive']) ? 1 : 0;
$tax_excluded   = isset($_POST['tax_excluded']) ? 1 : 0;
$negotiable     = isset($_POST['negotiable']) ? 1 : 0;
$brokerage      = clean($_POST['brokerage'] ?? '');
$description    = clean($_POST['description'] ?? '');

echo "<h3>Pricing:</h3>";
echo "Ownership: $ownership<br>";
echo "Expected Price: $expected_price<br>";
echo "Description: $description<br><br>";

/* AMENITIES */
$amenities        = clean($_POST['amenities'] ?? '');
$features         = clean($_POST['features'] ?? '');
$other_features   = isset($_POST['other_features']) ? clean(implode(',', $_POST['other_features'])) : '';
$power_backup     = clean($_POST['power_backup'] ?? '');
$property_facing  = clean($_POST['property_facing'] ?? '');
$type_of_flooring = clean($_POST['type_of_flooring'] ?? '');
$road_width       = (int)($_POST['width_of_facing_road'] ?? 0);
$advantages       = clean($_POST['location_advantages'] ?? '');

echo "<h3>Amenities:</h3>";
echo "Amenities: $amenities<br>";
echo "Features: $features<br>";
echo "Location Advantages: $advantages<br><br>";

// SQL INSERT with explicit column names (excluding propertiesid as it's auto-increment)
$sql = "
INSERT INTO properties (
    transaction_type, 
    property_category, 
    property_type, 
    phone,
    city, 
    locality, 
    sub_locality, 
    society, 
    house_no,
    bedrooms, 
    bathrooms, 
    balconies, 
    carpet_area, 
    carpet_unit,
    other_rooms, 
    furnishing, 
    covered_parking, 
    open_parking,
    total_floors, 
    property_floor, 
    availability,
    property_video, 
    property_photos,
    ownership, 
    expected_price, 
    price_per_sqft,
    all_inclusive, 
    tax_excluded, 
    negotiable, 
    brokerage, 
    description,
    amenities, 
    features, 
    other_features, 
    power_backup,
    property_facing, 
    type_of_flooring, 
    width_of_facing_road, 
    local_advantages,
    created_at
) VALUES (
    '$transaction_type',
    '$property_category',
    '$property_type',
    '$phone',
    '$city',
    '$locality',
    '$sub_locality',
    '$society',
    '$house_no',
    $bedrooms,
    $bathrooms,
    '$balconies',
    $carpet_area,
    '$carpet_unit',
    '$other_rooms',
    '$furnishing',
    $covered_parking,
    $open_parking,
    $total_floors,
    '$property_floor',
    '$availability',
    '$video_path',
    '$property_photos',
    '$ownership',
    $expected_price,
    $price_per_sqft,
    $all_inclusive,
    $tax_excluded,
    $negotiable,
    '$brokerage',
    '$description',
    '$amenities',
    '$features',
    '$other_features',
    '$power_backup',
    '$property_facing',
    '$type_of_flooring',
    $road_width,
    '$advantages',
    NOW()
)";

echo "<h3>SQL Query:</h3>";
echo "<pre>" . $sql . "</pre>";

if (mysqli_query($conn, $sql)) {
    $property_id = mysqli_insert_id($conn);
    echo "<h2 style='color: green;'>✅ Property added successfully with ID: " . $property_id . "</h2>";
    echo "<a href='../admin/property-listing.php'>View Property Listings</a>";
} else {
    echo "<h2 style='color: red;'>❌ DB Error:</h2>";
    echo "<pre>" . mysqli_error($conn) . "</pre>";
}
