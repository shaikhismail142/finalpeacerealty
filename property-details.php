<?php
require_once __DIR__ . '/lib/money.php';
include 'header.php';
include 'admin/config/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<p class='text-center'>Invalid property.</p>";
    exit;
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM properties WHERE id = $id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<p class='text-center'>Property not found.</p>";
    exit;
}

$row = mysqli_fetch_assoc($result);
?>

<?php
$images = [];
$videoPath = '';

if (!empty($row['property_photos'])) {
    $images = array_values(array_filter(array_map(function ($p) {
        $p = trim((string)$p);
        $p = preg_replace('#^/?(admin/)?uploads/properties/#', '', $p);
        return basename($p);
    }, explode(',', $row['property_photos']))));
}

if (!empty($row['property_video'])) {
    // Back-compat: older rows may have stored "uploads/properties/<file>".
    $videoFile = trim($row['property_video']);
    $videoFile = preg_replace('#^/?(admin/)?uploads/properties/#', '', $videoFile);
    $videoPath = 'admin/uploads/properties/' . $videoFile;
}
?>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        Thank you! Your enquiry has been sent successfully.
    </div>
<?php endif; ?>

<!-- ================= PAGE HEADER ================= -->
<section class="about-banner text-center py-5 bg-light">
    <div class="container">
        <h1 class="display-6">Property Details</h1>
        <p class="text-secondary">
            Luxury Property Overview
        </p>
    </div>
</section>

<!-- ================= PROPERTY DETAILS ================= -->
<section class="section-padding">
    <div class="container">

        <div class="row g-5">

            <!-- ================= LEFT SIDE ================= -->
            <div class="col-lg-8">

                <!-- PROPERTY IMAGE GALLERY -->
                <div class="property-gallery mb-4">

                    <!-- Main Image -->
                <div class="property-gallery mb-4">

<?php if (!empty($images)): ?>

<div id="propertyDetailCarousel" class="carousel slide" data-bs-ride="carousel">

    <div class="carousel-inner rounded">

        <?php foreach ($images as $index => $img): ?>
            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                <img src="admin/uploads/properties/<?= htmlspecialchars($img) ?>"
                     class="d-block w-100"
                     style="height:420px; object-fit:cover;"
                     alt="Property Image">
            </div>
        <?php endforeach; ?>

    </div>

    <?php if (count($images) > 1): ?>
    <button class="carousel-control-prev" type="button"
            data-bs-target="#propertyDetailCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button"
            data-bs-target="#propertyDetailCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
    <?php endif; ?>

</div>

<?php else: ?>

<img src="assets/images/no-image.jpg"
     class="img-fluid rounded"
     style="height:420px; object-fit:cover;"
     alt="No Image">

<?php endif; ?>

</div>

<?php if (!empty($videoPath)): ?>
<div class="mt-3">
    <video controls class="w-100 rounded">
        <source src="<?= htmlspecialchars($videoPath) ?>">
        Your browser does not support video.
    </video>
</div>
<?php endif; ?>

                </div>

                <!-- PROPERTY OVERVIEW -->
                <div class="property-box mb-4">
                    <h3><?= htmlspecialchars($row['property_type']) ?></h3>
                    <p class="text-muted"><?= htmlspecialchars($row['locality']) ?>, <?= htmlspecialchars($row['city']) ?></p>
                    
                    <?php
?>


                    <h4 class="text-warning">₹ <?= htmlspecialchars(format_inr_compact($row['expected_price'])) ?></h4>


                    <p>
                        <?= nl2br(htmlspecialchars($row['description'])) ?>
                    </p>
                </div>

                <!-- PROPERTY FEATURES -->
                <div class="property-box mb-4">
                    <h4>Property Features</h4>

                    <ul class="property-features">
                        <li><strong>Bedrooms:</strong> <?= $row['bedrooms'] ?></li>
                        <?php if (!empty($row['bathrooms'])): ?>
            <li><strong>Bathrooms:</strong> <?= $row['bathrooms'] ?></li>
        <?php endif; ?>

        <?php if (!empty($row['balconies'])): ?>
            <li><strong>Balconies:</strong> <?= $row['balconies'] ?></li>
        <?php endif; ?>

        <?php if (!empty($row['carpet_area'])): ?>
            <li>
                <strong>Area:</strong>
                <?= $row['carpet_area'] ?> <?= $row['carpet_unit'] ?>
            </li>
        <?php endif; ?>

        <?php if (!empty($row['property_category'])): ?>
            <li><strong>Property Type:</strong> <?= $row['property_category'] ?></li>
        <?php endif; ?>

        <?php if (!empty($row['availability'])): ?>
            <li><strong>Status:</strong> <?= ucfirst($row['availability']) ?></li>
        <?php endif; ?>

        <?php if (!empty($row['furnishing'])): ?>
            <li><strong>Furnishing:</strong> <?= ucfirst($row['furnishing']) ?></li>
        <?php endif; ?>

        <?php if (!empty($row['ownership'])): ?>
            <li><strong>Ownership:</strong> <?= ucfirst($row['ownership']) ?></li>
        <?php endif; ?>

        <?php if (!empty($row['property_facing'])): ?>
            <li><strong>Facing:</strong> <?= ucfirst($row['property_facing']) ?></li>
        <?php endif; ?>

        <?php if (!empty($row['total_floors'])): ?>
            <li><strong>Total Floors:</strong> <?= $row['total_floors'] ?></li>
        <?php endif; ?>

        <?php if (!empty($row['property_floor'])): ?>
            <li><strong>Property on Floor:</strong> <?= $row['property_floor'] ?></li>
        <?php endif; ?>

        <?php if (!empty($row['covered_parking']) || !empty($row['open_parking'])): ?>
            <li>
                <strong>Parking:</strong>
                Covered <?= (int)$row['covered_parking'] ?>,
                Open <?= (int)$row['open_parking'] ?>
            </li>
        <?php endif; ?>
                    </ul>
                </div>

                <!-- AMENITIES -->
                <?php if (!empty($row['amenities'])): ?>
<?php $amenities = explode(',', $row['amenities']); ?>

<div class="property-box mb-4">
    <h4>Amenities</h4>

    <div class="row">
        <?php foreach ($amenities as $amenity): ?>
            <div class="col-md-4 mb-2">
                ✔ <?= htmlspecialchars(ucfirst(trim($amenity))) ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php endif; ?>

                <!-- MAP -->
                <div class="property-box">
    <h4>Location Map</h4>
    <iframe
        src="https://www.google.com/maps?q=<?= urlencode($row['locality'] . ',' . $row['city']) ?>&output=embed"
        width="100%"
        height="300"
        style="border:0;"
        allowfullscreen=""
        loading="lazy">
    </iframe>
</div>

            </div>

            <!-- ================= RIGHT SIDE ================= -->
            <div class="col-lg-4">

                <!-- INQUIRY FORM -->
                <div class="property-inquiry-box shadow-sm">

    <h4 class="mb-3">Enquire Now</h4>

    <form method="POST" action="submit-enquiry.php">

        <input type="hidden" name="property_id" value="<?= $row['id'] ?>">

        <div class="mb-3">
            <input type="text" class="form-control" name="name" placeholder="Your Name" required>
        </div>

        <div class="mb-3">
            <input type="email" class="form-control" name="email" placeholder="Your Email" required>
        </div>

        <div class="mb-3">
            <input type="tel" class="form-control" name="phone" placeholder="Phone Number" required>
        </div>

        <div class="mb-3">
            <textarea class="form-control" name="message" rows="4" placeholder="Message"></textarea>
        </div>

        <button type="submit" class="btn btn-gold w-100">
            Submit Enquiry
        </button>

    </form>

</div>


            </div>

        </div>

    </div>
</section>

<?php include 'footer.php'; ?>
