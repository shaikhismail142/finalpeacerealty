<?php
include 'header.php';
include 'admin/config/db.php';

// Sort: newest/oldest/title
$sort = $_GET['sort'] ?? 'newest';
$sort = is_string($sort) ? strtolower(trim($sort)) : 'newest';
$orderBy = 'id DESC';
if ($sort === 'oldest') {
    $orderBy = 'id ASC';
} elseif ($sort === 'title') {
    $orderBy = 'video_title ASC, id DESC';
}

// Fetch active videos.
$videosRes = mysqli_query(
    $conn,
    "SELECT * FROM videos
     WHERE status='Active' AND video_type='video'
     ORDER BY $orderBy"
);

$videoRows = [];
if ($videosRes) {
    while ($r = mysqli_fetch_assoc($videosRes)) {
        $videoRows[] = $r;
    }
}
?>

<style>
.video-toolbar {
    display: flex;
    gap: 12px;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
}

.video-scroll-wrap {
    position: relative;
}

.video-scroll {
    display: flex;
    gap: 18px;
    overflow-x: auto;
    padding: 6px 2px 14px;
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
}

.video-scroll::-webkit-scrollbar {
    height: 10px;
}
.video-scroll::-webkit-scrollbar-thumb {
    background: rgba(0,0,0,0.15);
    border-radius: 999px;
}

.video-item {
    flex: 0 0 260px;
    scroll-snap-align: start;
}

.video-nav-btn {
    position: absolute;
    top: 40%;
    transform: translateY(-50%);
    border: none;
    width: 42px;
    height: 42px;
    border-radius: 999px;
    background: rgba(255,255,255,0.95);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 2;
}

.video-nav-btn:hover {
    background: #fff;
}

.video-nav-btn.prev { left: -14px; }
.video-nav-btn.next { right: -14px; }
.video-scroll-wrap.has-nav .video-nav-btn { display: flex; }

.video-card .video-thumb {
    position: relative;
    overflow: hidden;
    border-radius: 14px;
}

.video-card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    transition: transform 0.3s ease;
    border-radius: 14px;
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
        <h1 class="display-6">Peace Realty Videos</h1>
        <p class="text-secondary">
            Watch our property tours, site visits & real estate updates
        </p>
    </div>
</section>

<!-- ================= VIDEOS ================= -->
<section class="section-padding">
    <div class="container">

        <div class="video-toolbar mb-3">
            <h3 class="mb-0">Latest Videos</h3>

            <form method="GET" class="d-flex align-items-center gap-2">
                <label class="small text-muted mb-0">Sort</label>
                <select class="form-select form-select-sm" name="sort" onchange="this.form.submit()">
                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
                    <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Oldest</option>
                    <option value="title" <?= $sort === 'title' ? 'selected' : '' ?>>Title</option>
                </select>
            </form>
        </div>

        <?php if (count($videoRows) === 0) { ?>
            <div class="text-center text-muted">
                No videos available right now.
            </div>
        <?php } else { ?>

            <div class="video-scroll-wrap <?= (count($videoRows) > 5) ? 'has-nav' : '' ?>">
                <button type="button" class="video-nav-btn prev" aria-label="Previous" onclick="scrollVideos(-1)">‹</button>
                <button type="button" class="video-nav-btn next" aria-label="Next" onclick="scrollVideos(1)">›</button>

                <div class="video-scroll" id="videoScroll">
                    <?php foreach ($videoRows as $row) { ?>
                        <?php
                        parse_str(parse_url($row['youtube_link'], PHP_URL_QUERY), $yt);
                        $youtube_id = $yt['v'] ?? '';

                        $thumb = !empty($youtube_id)
                            ? 'https://img.youtube.com/vi/'.$youtube_id.'/hqdefault.jpg'
                            : 'assets/images/video-placeholder.jpg';
                        ?>

                        <div class="video-item">
                            <a href="#"
                               class="video-card text-decoration-none text-dark"
                               data-bs-toggle="modal"
                               data-bs-target="#videoModal"
                               data-youtube-id="<?= htmlspecialchars($youtube_id) ?>"
                               data-title="<?= htmlspecialchars($row['video_title']) ?>"
                               onclick="return false;">

                                <div class="video-thumb">
                                    <img src="<?= $thumb; ?>" alt="<?= htmlspecialchars($row['video_title']); ?>">
                                    <span class="play-icon" style="height:35px;width:35px;">▶</span>
                                </div>

                                <h6 class="mt-3 mb-0">
                                    <?= htmlspecialchars($row['video_title']); ?>
                                </h6>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>

        <?php } ?>

    </div>
</section>

<!-- Video Modal (plays on-site) -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="videoModalTitle">Video</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="ratio ratio-16x9">
          <iframe id="videoModalFrame"
                  src="about:blank"
                  title="YouTube video"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  allowfullscreen></iframe>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function scrollVideos(dir) {
  const scroller = document.getElementById('videoScroll');
  if (!scroller) return;
  // Roughly 5 cards per "page".
  scroller.scrollBy({ left: dir * 5 * 280, behavior: 'smooth' });
}

// Wire modal to embed video and stop playback on close.
(function () {
  const modal = document.getElementById('videoModal');
  const frame = document.getElementById('videoModalFrame');
  const title = document.getElementById('videoModalTitle');
  if (!modal || !frame || !title) return;

  modal.addEventListener('show.bs.modal', function (event) {
    const trigger = event.relatedTarget;
    const id = trigger && trigger.getAttribute('data-youtube-id');
    const t = trigger && trigger.getAttribute('data-title');
    title.textContent = t || 'Video';

    if (!id) {
      frame.src = 'about:blank';
      return;
    }

    frame.src = 'https://www.youtube.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0';
  });

  modal.addEventListener('hidden.bs.modal', function () {
    frame.src = 'about:blank';
  });
})();
</script>

<?php include 'footer.php'; ?>

