<?php
include "config/db.php";

if (!isset($_GET['id'])) {
    header("Location: video_list.php");
    exit();
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM videos WHERE id = $id");
$video = mysqli_fetch_assoc($result);

if (!$video) {
    header("Location: video_list.php");
    exit();
}

/* UPDATE LOGIC */
if (isset($_POST['update'])) {

    $title  = mysqli_real_escape_string($conn, $_POST['video_title']);
    $link   = mysqli_real_escape_string($conn, $_POST['youtube_link']);
    $desc   = mysqli_real_escape_string($conn, $_POST['short_description']);
    $status = $_POST['status'];

    $image_name = $video['cover_image'];

    if (!empty($_FILES['cover_image']['name'])) {
        if ($image_name && file_exists("uploads/videos/".$image_name)) {
            unlink("uploads/videos/".$image_name);
        }

        $image_name = time() . "_" . $_FILES['cover_image']['name'];
        move_uploaded_file(
            $_FILES['cover_image']['tmp_name'],
            "uploads/videos/" . $image_name
        );
    }

    mysqli_query($conn, "UPDATE videos SET
        video_title='$title',
        youtube_link='$link',
        short_description='$desc',
        cover_image='$image_name',
        status='$status'
        WHERE id=$id
    ");

    header("Location: video_list.php?updated=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Video - Peace Realty</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

<style>
  .admin-wrap {
    max-width: 820px;
    margin: auto;
  }

  .video-preview {
    background: #f8f9fa;
    border: 1px dashed #ccc;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    font-size: 0.9rem;
    color: var(--text-muted);
  }
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar sticky-top">
  <div class="container-fluid px-md-5">
    <a class="navbar-brand" href="#">Peace Realty</a>
    <div>
      <i class="bi bi-person-circle nav-icon"></i>
      <i class="bi bi-list nav-icon"></i>
    </div>
  </div>
</nav>

<!-- ADD VIDEO FORM -->
<section class="hero-section">
  <div class="container admin-wrap">

    <div class="property-card">

      <h3 class="card-title">✏️ Edit Video</h3>
      
<form method="POST" enctype="multipart/form-data">

    <label class="form-label">Video Title</label>
    <input type="text" name="video_title" class="form-control mb-3"
           value="<?= $video['video_title']; ?>" required>

    <label class="form-label">YouTube Link</label>
    <input type="url" name="youtube_link" class="form-control mb-3"
           value="<?= $video['youtube_link']; ?>" required>

    <label class="form-label">Short Description</label>
    <textarea name="short_description" class="form-control mb-3"
              rows="3"><?= $video['short_description']; ?></textarea>

    <label class="form-label">Cover Image</label>
    <input type="file" name="cover_image" class="form-control mb-2">

    <?php if ($video['cover_image']) { ?>
      <img src="uploads/videos/<?= $video['cover_image']; ?>"
           style="width:120px;border-radius:8px;margin-bottom:15px">
    <?php } ?>

    <label class="form-label">Status</label>
    <select name="status" class="form-control mb-4">
      <option value="Active" <?= $video['status']=='Active'?'selected':'' ?>>Active</option>
      <option value="Inactive" <?= $video['status']=='Inactive'?'selected':'' ?>>Inactive</option>
    </select>

    <button type="submit" name="update" class="btn btn-success">
      Update Video
    </button>

    <a href="video_list.php" class="btn btn-secondary ms-2">
      Cancel
    </a>

  </form>
      <div class="text-center mt-3">
        <a href="video_list.php"
           class="fw-bold text-decoration-none"
           style="color: var(--primary-blue);">
          View Video List →
        </a>
      </div>

    </div>

  </div>
</section>

</body>
</html>
