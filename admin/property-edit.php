<?php
require_once __DIR__ . "/partials/header.php";
require_once __DIR__ . "/config/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='p-4'><div class='alert alert-danger'>Invalid request.</div></div>";
    exit;
}

$id = (int) $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM properties WHERE id = $id");
$property = $res ? mysqli_fetch_assoc($res) : null;

if (!$property) {
    echo "<div class='p-4'><div class='alert alert-danger'>Property not found.</div></div>";
    exit;
}

$photos = [];
if (!empty($property['property_photos'])) {
    $photos = array_values(array_filter(array_map(function ($p) {
        $p = trim((string)$p);
        $p = preg_replace('#^/?(admin/)?uploads/properties/#', '', $p);
        return basename($p);
    }, explode(',', (string)$property['property_photos']))));
}

$videoFile = '';
if (!empty($property['property_video'])) {
    $videoFile = trim((string)$property['property_video']);
    $videoFile = preg_replace('#^/?(admin/)?uploads/properties/#', '', $videoFile);
    $videoFile = basename($videoFile);
}
?>

<div class="content-wrapper">
  <div class="container" style="max-width: 980px;">
    <div class="property-card">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
          <h3 class="card-title mb-1">Edit Property</h3>
          <p class="card-subtitle mb-0">Update details, photos, and video</p>
        </div>
        <div class="d-flex gap-2">
          <a class="btn btn-outline-secondary btn-sm" href="property-listing.php">
            <i class="bi bi-arrow-left"></i> Back
          </a>
        </div>
      </div>

      <?php if (isset($_GET['success'])) { ?>
        <div class="alert alert-success mt-3 mb-0">Saved successfully.</div>
      <?php } ?>
      <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger mt-3 mb-0">Failed to save. Please try again.</div>
      <?php } ?>

      <hr>

      <form method="POST" action="model/update_property.php" enctype="multipart/form-data" class="row g-3">
        <input type="hidden" name="id" value="<?= (int)$property['id'] ?>">

        <div class="col-md-4">
          <label class="form-label">Transaction</label>
          <select class="form-select" name="transaction_type">
            <?php foreach (['sell' => 'Sell', 'rent' => 'Rent / Lease', 'pg' => 'PG'] as $k => $v) { ?>
              <option value="<?= $k ?>" <?= (($property['transaction_type'] ?? '') === $k) ? 'selected' : '' ?>><?= $v ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Property Category</label>
          <select class="form-select" name="property_category">
            <?php foreach (['Residential' => 'Residential', 'Commercial' => 'Commercial', 'LandPlot' => 'Land / Plot'] as $k => $v) { ?>
              <option value="<?= $k ?>" <?= (($property['property_category'] ?? '') === $k) ? 'selected' : '' ?>><?= $v ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Property Type</label>
          <input class="form-control" name="property_type" value="<?= htmlspecialchars((string)($property['property_type'] ?? '')) ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label">City</label>
          <input class="form-control" name="city" value="<?= htmlspecialchars((string)($property['city'] ?? '')) ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label">Locality</label>
          <input class="form-control" name="locality" value="<?= htmlspecialchars((string)($property['locality'] ?? '')) ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label">Phone</label>
          <input class="form-control" name="phone" value="<?= htmlspecialchars((string)($property['phone'] ?? '')) ?>">
        </div>

        <div class="col-md-3">
          <label class="form-label">Bedrooms</label>
          <input type="number" class="form-control" name="bedrooms" value="<?= (int)($property['bedrooms'] ?? 0) ?>" min="0">
        </div>

        <div class="col-md-3">
          <label class="form-label">Bathrooms</label>
          <input type="number" class="form-control" name="bathrooms" value="<?= (int)($property['bathrooms'] ?? 0) ?>" min="0">
        </div>

        <div class="col-md-3">
          <label class="form-label">Carpet Area</label>
          <input type="number" class="form-control" name="carpet_area" value="<?= htmlspecialchars((string)($property['carpet_area'] ?? '')) ?>" min="0">
        </div>

        <div class="col-md-3">
          <label class="form-label">Unit</label>
          <select class="form-select" name="carpet_unit">
            <?php foreach (['sqft' => 'sq.ft', 'sqm' => 'sq.m'] as $k => $v) { ?>
              <option value="<?= $k ?>" <?= (($property['carpet_unit'] ?? 'sqft') === $k) ? 'selected' : '' ?>><?= $v ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Expected Price</label>
          <input class="form-control" name="expected_price" value="<?= htmlspecialchars((string)($property['expected_price'] ?? '')) ?>" placeholder="e.g. 1,60,00,000 or 1.6 Cr">
        </div>

        <div class="col-md-4">
          <label class="form-label">Availability</label>
          <select class="form-select" name="availability">
            <?php foreach (['ready' => 'Ready to move', 'under' => 'Under construction'] as $k => $v) { ?>
              <option value="<?= $k ?>" <?= (($property['availability'] ?? '') === $k) ? 'selected' : '' ?>><?= $v ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Ownership</label>
          <input class="form-control" name="ownership" value="<?= htmlspecialchars((string)($property['ownership'] ?? '')) ?>">
        </div>

        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea class="form-control" rows="5" name="description"><?= htmlspecialchars((string)($property['description'] ?? '')) ?></textarea>
        </div>

        <div class="col-12">
          <h6 class="mt-2 mb-2">Current Media</h6>
          <div class="row g-3">
            <div class="col-md-6">
              <div class="border rounded p-3">
                <div class="d-flex align-items-center justify-content-between">
                  <div class="fw-semibold">Video</div>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remove_video" value="1" id="remove_video">
                    <label class="form-check-label small" for="remove_video">Remove</label>
                  </div>
                </div>
                <div class="small text-muted mt-2">
                  <?= $videoFile ? htmlspecialchars($videoFile) : 'No video' ?>
                </div>
                <?php if ($videoFile) { ?>
                  <video class="w-100 rounded mt-2" controls>
                    <source src="uploads/properties/<?= htmlspecialchars($videoFile) ?>">
                  </video>
                <?php } ?>
              </div>
            </div>

            <div class="col-md-6">
              <div class="border rounded p-3">
                <div class="fw-semibold">Photos</div>
                <div class="small text-muted mt-2"><?= count($photos) ? (count($photos) . ' photo(s)') : 'No photos' ?></div>
                <?php if (count($photos)) { ?>
                  <div class="d-flex flex-wrap gap-2 mt-2">
                    <?php foreach ($photos as $p) { ?>
                      <img src="uploads/properties/<?= htmlspecialchars($p) ?>" style="width:72px;height:54px;object-fit:cover;border-radius:8px;" alt="">
                    <?php } ?>
                  </div>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label">Replace/Upload Video</label>
          <input type="file" class="form-control" name="property_video" accept="video/*">
          <div class="form-text">Max 80MB. Allowed: mp4, mov, avi, wmv, webm, flv, mkv</div>
        </div>

        <div class="col-md-6">
          <label class="form-label">Upload Photos</label>
          <input type="file" class="form-control" name="property_photos[]" multiple accept="image/*">
          <div class="form-text">If you upload new photos they will be appended (up to 7) unless you choose Replace below.</div>
        </div>

        <div class="col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="replace_photos" value="1" id="replace_photos">
            <label class="form-check-label" for="replace_photos">Replace existing photos with new uploads</label>
          </div>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2">
          <button class="btn btn-outline-secondary" type="reset">Reset</button>
          <button class="btn btn-primary" type="submit">
            <i class="bi bi-save"></i> Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

</div> <!-- .main-content (opened in partials/header.php) -->

<script>
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('active');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
