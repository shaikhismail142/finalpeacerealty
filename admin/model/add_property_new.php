<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "conn_db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

function clean($v) {
    return mysqli_real_escape_string($GLOBALS['conn'], trim($v));
}

/* ================= BASIC ================= */
$transaction_type  = clean($_POST['transaction_type'] ?? '');
$property_category = clean($_POST['property_category'] ?? '');
$property_type     = clean($_POST['property_type'] ?? '');
$phone             = clean($_POST['phone'] ?? '');

/* ================= LOCATION ================= */
$city         = clean($_POST['city'] ?? '');
$locality     = clean($_POST['locality'] ?? '');
$sub_locality = clean($_POST['sub_locality'] ?? '');
$society      = clean($_POST['society'] ?? '');
$house_no     = clean($_POST['house_no'] ?? '');

/* ================= PROFILE ================= */
$bedrooms        = $_POST['bedrooms'] ?? '';
$bathrooms       = $_POST['bathrooms'] ?? '';
$balconies       = clean($_POST['balconies'] ?? '');
if ($balconies === '4+') $balconies = '4';

$bedrooms  = (int)$bedrooms;
$bathrooms = (int)$bathrooms;

$carpet_area     = $_POST['carpet_area'] ?? '';
$carpet_unit     = clean($_POST['carpet_unit'] ?? '');

$other_rooms     = clean($_POST['other_rooms'] ?? '');
$furnishing      = clean($_POST['furnishing'] ?? '');
$covered_parking = (int)($_POST['covered_parking'] ?? 0);
$open_parking    = (int)($_POST['open_parking'] ?? 0);
$total_floors    = (int)($_POST['total_floors'] ?? 0);
$property_floor  = clean($_POST['property_floor'] ?? '');
$availability    = clean($_POST['availability'] ?? '');

/* ================= REQUIRED CHECK ================= */
/* ================= REQUIRED CHECK ================= */
/* ================= REQUIRED CHECK ================= */
if (
    $transaction_type === '' ||
    $property_category === '' ||
    $property_type === '' ||
    $phone === '' ||
    $city === '' ||
    $locality === '' ||
    $bedrooms === '' ||
    $bathrooms === '' ||
    $carpet_area === '' ||
    (int)$bedrooms <= 0 ||
    (int)$bathrooms <= 0 ||
    (int)$carpet_area <= 0
) {
    echo '<pre>';
    print_r($_POST);
    echo '</pre>';
    die("❌ Required fields missing");
}


/* ================= UPLOAD PATHS ================= */
$baseDir = __DIR__ . '/uploads/';
$baseUrl = 'admin/model/uploads/';

$videoDir = $baseDir . 'videos/';
$photoDir = $baseDir . 'photos/';

if (!file_exists($videoDir)) mkdir($videoDir, 0777, true);
if (!file_exists($photoDir)) mkdir($photoDir, 0777, true);

/* ================= VIDEO ================= */
$video_path = '';
if (!empty($_FILES['property_video']['name'])) {
    $videoName = time() . '_' . basename($_FILES['property_video']['name']);
    if (move_uploaded_file($_FILES['property_video']['tmp_name'], $videoDir . $videoName)) {
        $video_path = $baseUrl . 'videos/' . $videoName;
    }
}

/* ================= PHOTOS ================= */
$photos = [];
if (!empty($_FILES['property_photos']['name'][0])) {
    foreach ($_FILES['property_photos']['tmp_name'] as $i => $tmp) {
        if ($_FILES['property_photos']['error'][$i] === UPLOAD_ERR_OK) {
            $photoName = time() . '_' . basename($_FILES['property_photos']['name'][$i]);
            if (move_uploaded_file($tmp, $photoDir . $photoName)) {
                $photos[] = $baseUrl . 'photos/' . $photoName;
            }
        }
    }
}
$property_photos = clean(implode(',', $photos));

/* ================= PRICING ================= */
$ownership      = clean($_POST['ownership'] ?? '');
$expected_price = (int)($_POST['expected_price'] ?? 0);
$price_per_sqft = (int)($_POST['price_per_sqft'] ?? 0);
$all_inclusive  = isset($_POST['all_inclusive']) ? 1 : 0;
$tax_excluded   = isset($_POST['tax_excluded']) ? 1 : 0;
$negotiable     = isset($_POST['negotiable']) ? 1 : 0;
$brokerage      = clean($_POST['brokerage'] ?? '');
$description    = clean($_POST['description'] ?? '');

/* ================= AMENITIES ================= */
$amenities        = clean($_POST['amenities'] ?? '');
$features         = clean($_POST['features'] ?? '');
$other_features   = isset($_POST['other_features']) ? clean(implode(',', $_POST['other_features'])) : '';
$power_backup     = clean($_POST['power_backup'] ?? '');
$property_facing  = clean($_POST['property_facing'] ?? '');
$type_of_flooring = clean($_POST['type_of_flooring'] ?? '');
$road_width       = (int)($_POST['width_of_facing_road'] ?? 0);
$advantages       = clean($_POST['location_advantages'] ?? '');

/* ================= INSERT ================= */
$sql = "
INSERT INTO properties (
transaction_type, property_category, property_type, phone,
city, locality, sub_locality, society, house_no,
bedrooms, bathrooms, balconies, carpet_area, carpet_unit,
other_rooms, furnishing, covered_parking, open_parking,
total_floors, property_floor, availability,
property_video, property_photos,
ownership, expected_price, price_per_sqft,
all_inclusive, tax_excluded, negotiable,
brokerage, description,
amenities, features, other_features, power_backup,
property_facing, type_of_flooring, width_of_facing_road, local_advantages,
created_at
) VALUES (
'$transaction_type','$property_category','$property_type','$phone',
'$city','$locality','$sub_locality','$society','$house_no',
$bedrooms,$bathrooms,'$balconies',$carpet_area,'$carpet_unit',
'$other_rooms','$furnishing',$covered_parking,$open_parking,
$total_floors,'$property_floor','$availability',
'$video_path','$property_photos',
'$ownership',$expected_price,$price_per_sqft,
$all_inclusive,$tax_excluded,$negotiable,
'$brokerage','$description',
'$amenities','$features','$other_features','$power_backup',
'$property_facing','$type_of_flooring',$road_width,'$advantages',
NOW()
)";

if (mysqli_query($conn, $sql)) {
    echo "✅ Property added successfully";
} else {
    echo "❌ DB Error: " . mysqli_error($conn) . "<br>";
    echo "<pre>$sql</pre>";
}
