<?php
require_once __DIR__ . '/lib/money.php';
include 'header.php';
include 'admin/config/db.php'; // <-- your DB connection file
?>

<?php
$sql = "SELECT * FROM properties WHERE 1";

if (!empty($_GET['property_category'])) {
    $category = mysqli_real_escape_string($conn, $_GET['property_category']);
    $sql .= " AND property_category = '$category'";
}

if (!empty($_GET['location'])) {
    $location = mysqli_real_escape_string($conn, $_GET['location']);
    $sql .= " AND (city LIKE '%$location%' OR locality LIKE '%$location%')";
}

$sort = $_GET['sort'] ?? 'newest';
$sort = is_string($sort) ? $sort : 'newest';
$sort = strtolower(trim($sort));

// Default: newest first.
$orderBy = "created_at DESC";
if ($sort === 'oldest') {
    $orderBy = "created_at ASC";
} elseif ($sort === 'price_low') {
    // Best-effort numeric sort (works for numeric strings like "1,60,00,000").
    $orderBy = "CAST(REPLACE(expected_price, ',', '') AS DECIMAL(20,4)) ASC, created_at DESC";
} elseif ($sort === 'price_high') {
    $orderBy = "CAST(REPLACE(expected_price, ',', '') AS DECIMAL(20,4)) DESC, created_at DESC";
}

$sql .= " ORDER BY {$orderBy}";

$result = mysqli_query($conn, $sql);


?>
<!-- ================= PAGE HEADER ================= -->
<section class="about-banner text-center py-5 bg-light">
    <div class="container">
        <h1 class="display-6">Properties</h1>
        <p class="text-secondary">
            Explore Residential, Commercial & Land Properties
        </p>
    </div>
</section>

<style>
/* Keep cards aligned even with different title/metadata lengths. */
.property-card { height: 100%; display: flex; flex-direction: column; }
.property-image img { width: 100%; height: 220px; object-fit: cover; }
.property-info { flex: 1; display: flex; flex-direction: column; }
.property-info .btn { margin-top: auto; }
</style>

<!-- ================= PROPERTY LISTING ================= -->
<section class="section-padding">
    <div class="container">

        <div class="row">

            <!-- ================= FILTER SIDEBAR ================= -->
            <div class="col-lg-3 mb-4">

                <div class="filter-box p-4 shadow-sm">

                    <h5 class="mb-3">Filter Properties</h5>

                    <form method="GET">

    <div class="mb-3">
        <label class="form-label">Property Type</label>
        <select class="form-select" name="property_category">
            <option value="">All</option>
            <option value="Residential" <?= (($_GET['property_category'] ?? '') === 'Residential') ? 'selected' : '' ?>>Residential</option>
            <option value="Commercial" <?= (($_GET['property_category'] ?? '') === 'Commercial') ? 'selected' : '' ?>>Commercial</option>
            <option value="LandPlot" <?= (($_GET['property_category'] ?? '') === 'LandPlot') ? 'selected' : '' ?>>Land / Plot</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Location</label>
        <input type="text" class="form-control" name="location" placeholder="Enter location" value="<?= htmlspecialchars($_GET['location'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Sort</label>
        <select class="form-select" name="sort">
            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
            <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Oldest</option>
            <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
            <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
        </select>
    </div>

    <button class="btn btn-gold w-100">Apply Filters</button>

</form>


                </div>

            </div>

            <!-- ================= PROPERTY GRID ================= -->
            <div class="col-lg-9">

                <div class="row g-4">

<?php if (mysqli_num_rows($result) > 0): ?>
<?php while ($row = mysqli_fetch_assoc($result)): ?>

    <div class="col-md-6 col-lg-4">
        <div class="property-card">
<div class="property-image">

<?php
$images = [];
if (!empty($row['property_photos'])) {
    $images = array_values(array_filter(array_map(function ($p) {
        $p = trim((string)$p);
        $p = preg_replace('#^/?(admin/)?uploads/properties/#', '', $p);
        return basename($p);
    }, explode(',', $row['property_photos']))));
}
?>

<?php if (!empty($images)): ?>

<div id="propertyCarousel<?= $row['id'] ?>"
     class="carousel slide"
     data-bs-ride="carousel">

    <div class="carousel-inner" style="margin-bottom: 15px;">

        <?php foreach ($images as $index => $img): ?>
            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                <img src="admin/uploads/properties/<?= htmlspecialchars($img) ?>"
                     class="d-block w-100"
                     alt="Property Image">
            </div>
        <?php endforeach; ?>

    </div>

    <?php if (count($images) > 1): ?>
    <button class="carousel-control-prev" type="button"
            data-bs-target="#propertyCarousel<?= $row['id'] ?>" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button"
            data-bs-target="#propertyCarousel<?= $row['id'] ?>" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
    <?php endif; ?>

</div>

<?php else: ?>

<img src="assets/images/no-image.jpg" alt="No Image">

<?php endif; ?>

</div>
<div class="property-info">
                <h5><?= htmlspecialchars($row['property_type']) ?></h5>

                <p class="location">
                    <?= htmlspecialchars($row['locality']) ?>,
                    <?= htmlspecialchars($row['city']) ?>
                </p>

                <div class="property-meta">
                    <?php if ($row['bedrooms']): ?>
                        <span>🛏 <?= $row['bedrooms'] ?> Beds</span>
                    <?php endif; ?>

                    <?php if ($row['bathrooms']): ?>
                        <span>🛁 <?= $row['bathrooms'] ?> Baths</span>
                    <?php endif; ?>

                    <?php if ($row['carpet_area']): ?>
                        <span>📐 <?= $row['carpet_area'] ?> <?= $row['carpet_unit'] ?></span>
                    <?php endif; ?>
                </div>
                
                

                <p class="price">₹ <?= htmlspecialchars(format_inr_compact($row['expected_price'])) ?></p>


                <a href="property-details.php?id=<?= $row['id'] ?>" class="btn btn-outline-gold btn-sm">
                    View Details
                </a>
            </div>






            

        </div>
    </div>

<?php endwhile; ?>
<?php else: ?>
    <p class="text-center text-muted">No properties found.</p>
<?php endif; ?>

</div>


                    <!-- PROPERTY CARD -->
                    

                </div>

                <!-- LOAD MORE (client-side) -->
                <div class="mt-4 text-center">
                    <button id="loadMoreBtn" type="button" class="btn btn-outline-gold btn-sm" style="display:none;">
                        Load More
                    </button>
                </div>

            </div>

        </div>

    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Simple progressive reveal so the page stays fast and scroll-friendly.
(function () {
  const cards = Array.from(document.querySelectorAll('.property-card')).map(el => el.closest('.col-md-6'));
  const btn = document.getElementById('loadMoreBtn');
  if (!cards.length || !btn) return;

  const STEP = 12;
  let visible = 0;

  function apply() {
    cards.forEach((c, i) => {
      c.style.display = i < visible ? '' : 'none';
    });
    btn.style.display = visible < cards.length ? '' : 'none';
  }

  btn.addEventListener('click', function () {
    visible = Math.min(cards.length, visible + STEP);
    apply();
    // Keep the user in context after revealing more.
    btn.scrollIntoView({ behavior: 'smooth', block: 'center' });
  });

  visible = Math.min(cards.length, STEP);
  apply();
})();
</script>


<?php include 'footer.php'; ?>
