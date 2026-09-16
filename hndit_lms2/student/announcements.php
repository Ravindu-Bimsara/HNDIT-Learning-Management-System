<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<main class="main-content fade-in">

    <?php
    $heroTitle    = 'Announcements';
    $heroSubtitle = 'Stay updated with the latest news, events, and academic notices.';
    $heroIcon     = 'fa-bullhorn';
    $heroVariant  = 'purple';
    $heroLabel    = 'Student Portal';
    ?>

    <?php
    /* ── Featured Slider: latest 6 announcements ── */
    $sliderStmt  = $pdo->query(
        "SELECT a.*, u.name AS posted_by_name
         FROM announcements a
         JOIN users u ON a.posted_by = u.id
         ORDER BY a.date DESC
         LIMIT 6"
    );
    $sliderItems = $sliderStmt->fetchAll();
    ?>

    <?php if (!empty($sliderItems)): ?>
    <section class="ann-slider-section scroll-reveal" data-dir="up" style="--reveal-delay:0s;">

        <div class="ann-slider-label">
            <i class="fas fa-fire"></i> Featured Announcements
        </div>

        <div class="ann-slider-track-wrap">

            <!-- Slides -->
            <div class="ann-slider-track" id="annSliderTrack">
                <?php foreach ($sliderItems as $i => $slide):
                    $sCat    = strtolower($slide['category'] ?? 'other');
                    $sImg    = $slide['image_path']
                               ? '../' . $slide['image_path']
                               : 'https://picsum.photos/seed/slider' . $slide['id'] . '/1200/500';
                    $sExcerpt = mb_substr($slide['message'], 0, 110) . (mb_strlen($slide['message']) > 110 ? '…' : '');
                ?>
                <div class="ann-slide <?= $i === 0 ? 'is-active' : '' ?>"
                     data-id="<?= $slide['id'] ?>"
                     tabindex="0"
                     role="button"
                     aria-label="<?= htmlspecialchars($slide['title']) ?>">

                    <div class="ann-slide__bg"
                         style="background-image:url('<?= htmlspecialchars($sImg) ?>');"></div>

                    <div class="ann-slide__overlay"></div>

                    <div class="ann-slide__content">
                        <div class="ann-slide__label">
                            <span class="ann-slide__cat"><?= strtoupper(htmlspecialchars($sCat)) ?></span>
                            &bull; <?= htmlspecialchars($slide['posted_by_name']) ?>
                            &bull; <?= date('Y-m-d', strtotime($slide['date'])) ?>
                        </div>
                        <h2 class="ann-slide__title"><?= htmlspecialchars($slide['title']) ?></h2>
                        <p class="ann-slide__excerpt"><?= htmlspecialchars($sExcerpt) ?></p>
                        <button class="ann-slide__btn"
                                onclick="event.stopPropagation(); openAnnouncementModal(<?= $slide['id'] ?>)">
                            <i class="fas fa-eye"></i> View Moments
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div><!-- /.ann-slider-track -->

            <!-- Arrows -->
            <button class="ann-slider-arrow ann-slider-arrow--prev" id="annSliderPrev" aria-label="Previous">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="ann-slider-arrow ann-slider-arrow--next" id="annSliderNext" aria-label="Next">
                <i class="fas fa-chevron-right"></i>
            </button>

            <!-- Counter -->
            <div class="ann-slider-counter" id="annSliderCounter">1 / <?= count($sliderItems) ?></div>

            <!-- Dots -->
            <div class="ann-slider-dots" id="annSliderDots">
                <?php foreach ($sliderItems as $i => $slide): ?>
                <button class="ann-slider-dot <?= $i === 0 ? 'is-active' : '' ?>"
                        aria-label="Slide <?= $i + 1 ?>"></button>
                <?php endforeach; ?>
            </div>

            <!-- Autoplay progress line -->
            <div class="ann-slider-progress" id="annSliderProgress"></div>

        </div><!-- /.ann-slider-track-wrap -->
    </section>
    <?php endif; ?>

    <div class="filter-toolbar scroll-reveal" data-dir="up" style="--reveal-delay:0.1s;">
        <div class="filter-search-wrap">
            <i class="fas fa-search"></i>
            <input type="text" id="announcement-search" class="glass-input" placeholder="Search announcements..." oninput="filterAnnouncements()">
        </div>
        <select id="announcement-category" class="glass-input filter-select" onchange="filterAnnouncements()">
            <option value="all">All Categories</option>
            <option value="academic">Academic</option>
            <option value="events">Events</option>
            <option value="sports">Sports</option>
            <option value="other">Other</option>
        </select>
    </div>

    <div class="announcements-grid" id="announcements-grid">
        <?php
        $stmt = $pdo->query("SELECT a.*, u.name as posted_by_name FROM announcements a JOIN users u ON a.posted_by = u.id ORDER BY a.date DESC");
        $announcements = [];
        $cardIndex = 0;

        if ($stmt->rowCount() > 0):
            while ($row = $stmt->fetch()):
                $announcements[$row['id']] = $row;

                $cat = strtolower($row['category'] ?? 'other');
                $catClass = 'cat-other';
                if ($cat === 'academic') $catClass = 'cat-academic';
                elseif ($cat === 'events') $catClass = 'cat-events';
                elseif ($cat === 'sports') $catClass = 'cat-sports';

                $img = $row['image_path'] ? '../' . $row['image_path'] : 'https://picsum.photos/seed/ann' . $row['id'] . '/600/300';
                // Continuous wave delay (not a tight 5-item modulo) so cards in the
                // same row/visible area clearly cascade in one after another instead
                // of all popping in together. Capped so long lists don't wait too long.
                $revealDelay = min($cardIndex * 0.15, 1.05);
                $cardIndex++;
        ?>
        <div class="announcement-card scroll-reveal" data-dir="up" style="--reveal-delay:<?= $revealDelay ?>s;"
             data-id="<?php echo $row['id']; ?>"
             data-category="<?php echo htmlspecialchars($cat); ?>"
             data-title="<?php echo htmlspecialchars(strtolower($row['title'])); ?>"
             data-message="<?php echo htmlspecialchars(strtolower($row['message'])); ?>">

            <div class="ann-card-cover">
                <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                <span class="ann-cat-badge <?php echo $catClass; ?>"><?php echo strtoupper(htmlspecialchars($cat)); ?></span>
            </div>

            <div class="ann-card-body">
                <div>
                    <h3 class="ann-card-title"><?php echo htmlspecialchars($row['title']); ?></h3>

                    <div class="ann-card-meta">
                        <span><i class="far fa-clock"></i> <?php echo date('M d, Y', strtotime($row['date'])); ?></span>
                        <span><i class="far fa-user"></i> <?php echo htmlspecialchars($row['posted_by_name']); ?></span>
                    </div>

                    <p class="ann-card-excerpt">
                        <?php echo htmlspecialchars(substr($row['message'], 0, 120)) . (strlen($row['message']) > 120 ? '...' : ''); ?>
                    </p>
                </div>

                <div class="ann-card-footer">
                    <?php if($row['event_date']): ?>
                        <span class="ann-event-date">
                            <i class="far fa-calendar-alt"></i> Event: <?php echo date('M d', strtotime($row['event_date'])); ?>
                        </span>
                    <?php else: ?>
                        <span></span>
                    <?php endif; ?>

                    <button class="glass-btn read-more-btn" onclick="openAnnouncementModal(<?php echo $row['id']; ?>)" style="padding:6px 14px;font-size:0.8rem;">
                        Read More <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php
            endwhile;
        else:
        ?>
        <div class="portal-empty-state scroll-reveal" data-dir="up">
            <i class="fas fa-bullhorn"></i>
            <h3>No Announcements</h3>
            <p>Check back later for recent news and updates.</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Modal moved to footer (root of document) for proper stacking -->
</main>

<?php
$annData = [];
foreach ($announcements as $id => $ann) {
    $authorStmt = $pdo->prepare("SELECT name FROM users WHERE id = ?");
    $authorStmt->execute([$ann['posted_by']]);
    $authorName = $authorStmt->fetchColumn();

    $annData[$id] = [
        'title' => $ann['title'],
        'message' => $ann['message'],
        'date' => date('M d, Y h:i A', strtotime($ann['date'])),
        'event_date' => $ann['event_date'] ? date('M d, Y', strtotime($ann['event_date'])) : null,
        'category' => $ann['category'] ?? 'other',
        'image_path' => $ann['image_path'] ? '../' . $ann['image_path'] : 'https://picsum.photos/seed/ann' . $ann['id'] . '/600/300',
        'author' => $authorName
    ];
}
?>

<script>
const announcementsData = <?php echo json_encode($annData); ?>;

const catBadgeClasses = {
    academic: 'cat-academic',
    events: 'cat-events',
    sports: 'cat-sports',
    other: 'cat-other'
};

function openAnnouncementModal(id) {
    const data = announcementsData[id];
    if (!data) return;

    document.getElementById('modal-cover-img').src = data.image_path;
    document.getElementById('modal-title').textContent = data.title;

    const badge = document.getElementById('modal-category-badge');
    badge.textContent = data.category.toUpperCase();
    badge.className = 'ann-cat-badge ' + (catBadgeClasses[data.category] || 'cat-other');
    badge.style.cssText = 'position:absolute;bottom:15px;left:15px;';

    document.getElementById('modal-date').innerHTML = '<i class="far fa-clock"></i> Posted: ' + data.date;
    document.getElementById('modal-author').innerHTML = '<i class="far fa-user"></i> By: ' + data.author;
    document.getElementById('modal-message').textContent = data.message;

    const eventDateEl = document.getElementById('modal-event-date');
    if (data.event_date) {
        eventDateEl.innerHTML = '<i class="far fa-calendar-alt"></i> Event Date: ' + data.event_date;
        eventDateEl.style.display = 'inline-flex';
    } else {
        eventDateEl.style.display = 'none';
    }

    openPortalModal('announcement-modal-backdrop');
}

function closeAnnouncementModal() {
    closePortalModal('announcement-modal-backdrop');
}

function filterAnnouncements() {
    const searchQuery = document.getElementById('announcement-search').value.toLowerCase().trim();
    const categoryQuery = document.getElementById('announcement-category').value;
    const cards = document.querySelectorAll('.announcement-card');

    cards.forEach(function (card) {
        const cat = card.getAttribute('data-category');
        const title = card.getAttribute('data-title');
        const message = card.getAttribute('data-message');

        const matchesSearch = title.includes(searchQuery) || message.includes(searchQuery);
        const matchesCategory = categoryQuery === 'all' || cat === categoryQuery;

        card.style.display = (matchesSearch && matchesCategory) ? 'flex' : 'none';
    });
}

/* ── Announcement Featured Slider ── */
(function () {
    var AUTOPLAY_MS = 5000;

    var track    = document.getElementById('annSliderTrack');
    var prevBtn  = document.getElementById('annSliderPrev');
    var nextBtn  = document.getElementById('annSliderNext');
    var counter  = document.getElementById('annSliderCounter');
    var progress = document.getElementById('annSliderProgress');
    var dotsWrap = document.getElementById('annSliderDots');

    if (!track) return;

    var slides  = track.querySelectorAll('.ann-slide');
    var dots    = dotsWrap ? dotsWrap.querySelectorAll('.ann-slider-dot') : [];
    var total   = slides.length;
    var current = 0;
    var timer   = null;

    function setSlide(idx) {
        if (idx === current) return;
        slides[current].classList.remove('is-active');
        if (dots[current]) dots[current].classList.remove('is-active');
        current = (idx + total) % total;
        slides[current].classList.add('is-active');
        if (dots[current]) dots[current].classList.add('is-active');
        track.style.transform = 'translateX(-' + (current * 100) + '%)';
        if (counter) counter.textContent = (current + 1) + ' / ' + total;
        restartProgress();
    }

    function next() { setSlide(current + 1); }
    function prev() { setSlide(current - 1); }

    function startAutoplay() {
        clearInterval(timer);
        timer = setInterval(next, AUTOPLAY_MS);
        restartProgress();
    }

    function stopAutoplay() {
        clearInterval(timer);
        if (progress) {
            progress.style.transition = 'none';
            progress.style.width = '0%';
        }
    }

    function restartProgress() {
        if (!progress) return;
        progress.style.transition = 'none';
        progress.style.width = '0%';
        void progress.offsetWidth;
        progress.style.transition = 'width ' + AUTOPLAY_MS + 'ms linear';
        progress.style.width = '100%';
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { prev(); stopAutoplay(); startAutoplay(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { next(); stopAutoplay(); startAutoplay(); });

    dots.forEach(function (dot, i) {
        dot.addEventListener('click', function () { setSlide(i); stopAutoplay(); startAutoplay(); });
    });

    slides.forEach(function (slide) {
        slide.addEventListener('click', function () {
            var id = parseInt(slide.getAttribute('data-id'), 10);
            if (id && typeof openAnnouncementModal === 'function') openAnnouncementModal(id);
        });
        slide.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); slide.click(); }
        });
    });

    /* Touch swipe */
    var touchStartX = null;
    track.addEventListener('touchstart', function (e) { touchStartX = e.changedTouches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', function (e) {
        if (touchStartX === null) return;
        var delta = e.changedTouches[0].clientX - touchStartX;
        touchStartX = null;
        if (Math.abs(delta) < 40) return;
        if (delta < 0) { next(); } else { prev(); }
        stopAutoplay(); startAutoplay();
    }, { passive: true });

    /* Pause on hover */
    var wrap = track.closest('.ann-slider-track-wrap');
    if (wrap) { wrap.addEventListener('mouseenter', stopAutoplay); wrap.addEventListener('mouseleave', startAutoplay); }

    /* Pause when tab hidden */
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) { stopAutoplay(); } else { startAutoplay(); }
    });

    startAutoplay();
})();
</script>

<style>
/* ── Scroll Reveal (matches materials.php) ── */
.scroll-reveal {
    opacity: 0;
    filter: blur(6px);
    transition:
        opacity 1.1s cubic-bezier(0.22, 1, 0.36, 1),
        transform 1.1s cubic-bezier(0.22, 1, 0.36, 1),
        filter 1.1s cubic-bezier(0.22, 1, 0.36, 1);
    transition-delay: var(--reveal-delay, 0s);
    will-change: opacity, transform, filter;
}
.scroll-reveal[data-dir="left"]  { transform: translateX(-90px) scale(0.96); }
.scroll-reveal[data-dir="right"] { transform: translateX(90px) scale(0.96); }
.scroll-reveal[data-dir="up"]    { transform: translateY(60px) scale(0.96); }
.scroll-reveal.is-visible {
    opacity: 1;
    transform: none;
    filter: blur(0);
}
</style>

<script>
/* ── Scroll Reveal (matches materials.php implementation) ── */
document.addEventListener('DOMContentLoaded', function () {
    var revealEls = document.querySelectorAll('.scroll-reveal');
    if (!revealEls.length) return;

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2, rootMargin: '0px 0px -60px 0px' });

        revealEls.forEach(function (el) { observer.observe(el); });
    } else {
        revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }
});
</script>

<?php include 'footer.php'; ?>
