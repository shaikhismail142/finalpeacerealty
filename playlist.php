<?php 
include 'header.php';
include 'admin/config/db.php';

/* Fetch active videos */
$videos = mysqli_query(
    $conn,
    "SELECT * FROM videos 
     WHERE status='Active' AND video_type='video' 
     ORDER BY id DESC"
);

/* Fetch active playlists */
$playlists = mysqli_query(
    $conn,
    "SELECT * FROM videos 
     WHERE status='Active' AND video_type='playlist' 
     ORDER BY id DESC"
);
?>

<style>
.video-card .video-thumb {
    position: relative;
    overflow: hidden;
}

.video-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.video-card:hover img {
    transform: scale(1.05);
}

.play-icon {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(0,0,0,0.6);
    color: #fff;
    font-size: 22px;
    padding: 12px 18px;
    border-radius: 50%;
}
</style>

<!-- ================= VIDEO BANNER ================= -->
<section class="about-banner text-center py-5 bg-light">
    <div class="container">
        <h1 class="display-6">Peace Realty Playlists</h1>
        <p class="text-secondary">
            Watch our property tours, site visits & real estate updates
        </p>
    </div>
</section>

<!-- ================= SINGLE VIDEOS ================= -->
<section class="section-padding">
    <div class="container">

        <h3 class="mb-4">Latest Playlists</h3>

        <div class="row g-4">

        <?php while ($pl = mysqli_fetch_assoc($playlists)) { ?>

            <?php
            // Extract playlist ID
            parse_str(parse_url($pl['youtube_link'], PHP_URL_QUERY), $plData);
            $playlist_id = $plData['list'] ?? '';
            ?>

            <div class="col-lg-6 col-md-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    <!-- REAL PLAYABLE YOUTUBE PREVIEW -->
                    <div class="ratio ratio-16x9">
                        <iframe
                            src="https://www.youtube.com/embed/videoseries?list=<?= htmlspecialchars($playlist_id); ?>"
                            title="<?= htmlspecialchars($pl['video_title']); ?>"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    </div>

                    <div class="card-body">
                        <h6 class="mb-0">
                            <?= htmlspecialchars($pl['video_title']); ?>
                        </h6>
                    </div>

                </div>
            </div>

        <?php } ?>

        <?php if (mysqli_num_rows($playlists) == 0) { ?>
            <div class="col-12 text-center text-muted">
                No playlists available right now.
            </div>
        <?php } ?>

        </div>
        

        
    </div>
</section>

<!-- ================= PLAYLIST SECTION ================= -->

<?php include 'footer.php'; ?>