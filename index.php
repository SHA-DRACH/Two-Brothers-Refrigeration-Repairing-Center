<?php
/**
 * Public landing page.
 * Air Conditioner Repair and Maintenance Management System (ACRMS)
 * Two Brothers Refrigeration Repairing Center, Liberia
 *
 * The hero slideshow, photo gallery and welcome video are managed by the
 * administrator under Home Page Media (admin/media.php). When nothing has
 * been uploaded yet, the bundled artwork and default welcome video are used.
 */
require_once __DIR__ . '/includes/uploads.php';

$pageTitle = 'Home';
$hasHero   = true;
$activeNav = 'index';

$brands       = fetchAll('SELECT brandname FROM tblbrands WHERE brandname <> ? ORDER BY brandname LIMIT 16', ['Other']);
$serviceTypes = fetchAll('SELECT servicetype, description FROM tblservicetype ORDER BY id LIMIT 6');
$partners     = publicPartners();

/* ---------------- Media (uploaded, with bundled fallbacks) ---------------- */
$defaultArt = [
    ['assets/img/slide-1.svg', 'Cool rooms, kept cool'],
    ['assets/img/slide-2.svg', 'Qualified technicians on every job'],
    ['assets/img/slide-3.svg', 'Track your repair online'],
    ['assets/img/slide-4.svg', 'Properly equipped workshop'],
];

$heroImages = array_map(static fn($m) => mediaUrl($m['storedname']), activeMedia('hero', 6));
if (!$heroImages) {
    $heroImages = array_map(static fn($a) => url($a[0]), $defaultArt);
}

$gallery = array_map(static fn($m) => ['src' => mediaUrl($m['storedname']), 'caption' => $m['caption'] ?: $m['title']],
                     activeMedia('gallery', 8));
$galleryIsDefault = !$gallery;
if ($galleryIsDefault) {
    $gallery = array_map(static fn($a) => ['src' => url($a[0]), 'caption' => $a[1]], $defaultArt);
}

$contracts = contractsWithImages(true, 3);

$video = activeMedia('video', 1)[0] ?? null;
$videoSrc    = $video ? mediaUrl($video['storedname']) : asset('assets/media/welcome.webm');
$videoType   = $video ? $video['mimetype'] : 'video/webm';
$videoPoster = $video && $video['posterstored'] ? mediaUrl($video['posterstored']) : asset('assets/media/welcome-poster.jpg');
$videoTitle  = $video['title'] ?? 'Welcome to Two Brothers Refrigeration';

/* ---------------- Live figures from the database ---------------- */
$figures = [
    'completed'   => countRows('SELECT COUNT(*) FROM tblrequest WHERE status = ?', [STATUS_COMPLETED]),
    'technicians' => countRows('SELECT COUNT(*) FROM tbltechnician WHERE status = 1'),
    'brands'      => count($brands),
    'services'    => countRows('SELECT COUNT(*) FROM tblservicetype'),
];

$serviceIcons = ['stars', 'thermometer-snow', 'lightning-charge', 'speedometer', 'gear-wide-connected', 'tools'];

include __DIR__ . '/includes/public-header.php';
?>

<!-- ============================ HERO ============================ -->
<section class="hero-v2" aria-label="Introduction">
    <div class="hero-slides" aria-hidden="true">
        <?php foreach ($heroImages as $i => $src): ?>
            <div class="hero-slide<?= $i === 0 ? ' is-active' : '' ?>" style="background-image:url('<?= e($src) ?>')"></div>
        <?php endforeach; ?>
    </div>

    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="hero-chip" data-aos="fade-down">
                    <span class="dot"><i class="bi bi-geo-alt-fill"></i></span>
                    Monrovia, <?= e(ORG_COUNTRY) ?> &middot; AC repair &amp; maintenance
                </span>
                <?php
                $heroTitle = e(site('hero_title'));
                $heroMark  = e(site('hero_highlight'));
                if ($heroMark !== '' && str_contains($heroTitle, $heroMark)) {
                    $heroTitle = preg_replace('/' . preg_quote($heroMark, '/') . '/', '<span class="grad">' . $heroMark . '</span>', $heroTitle, 1);
                }
                ?>
                <h1 class="hero-title" data-aos="fade-up" data-aos-delay="80"><?= $heroTitle ?></h1>
                <p class="hero-lead" data-aos="fade-up" data-aos-delay="160"><?= e(site('hero_lead')) ?></p>
                <div class="d-flex flex-wrap gap-2" data-aos="fade-up" data-aos-delay="240">
                    <?php if (isLoggedIn() && currentRole() === 'customer'): ?>
                        <a class="btn btn-warm btn-lg" href="<?= url('customer/new-request.php') ?>">
                            <i class="bi bi-plus-circle"></i> Request a Service
                        </a>
                        <a class="btn btn-glass btn-lg" href="<?= url('customer/requests.php') ?>">My Requests</a>
                    <?php else: ?>
                        <a class="btn btn-warm btn-lg" href="<?= url('auth/register.php') ?>">
                            <i class="bi bi-calendar2-check"></i> Book a Service
                        </a>
                        <a class="btn btn-glass btn-lg" href="#welcome-video">
                            <i class="bi bi-play-circle"></i> Watch Welcome Video
                        </a>
                    <?php endif; ?>
                </div>
                <ul class="hero-points" data-aos="fade-up" data-aos-delay="320">
                    <li><i class="bi bi-check-circle-fill"></i> Requests accepted 24/7</li>
                    <li><i class="bi bi-check-circle-fill"></i> A named technician on every job</li>
                    <li><i class="bi bi-check-circle-fill"></i> Charges visible to you</li>
                </ul>
            </div>

            <div class="col-lg-5" data-aos="fade-left" data-aos-delay="200">
                <div class="glass-card p-4 p-md-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="icon-tile grad"><i class="bi bi-search"></i></span>
                        <div>
                            <h2 class="h5 mb-0">Track a service request</h2>
                            <p class="small text-secondary mb-0">Use the number issued when you booked.</p>
                        </div>
                    </div>
                    <form action="<?= url('track.php') ?>" method="get" class="d-flex gap-2 mb-3">
                        <label class="visually-hidden" for="heroTrack">Service number</label>
                        <input type="text" class="form-control form-control-lg text-mono" id="heroTrack" name="servicenumber"
                               placeholder="TB-<?= date('Y') ?>-000000" required>
                        <button class="btn btn-primary btn-lg px-3" type="submit" aria-label="Track"><i class="bi bi-arrow-right"></i></button>
                    </form>
                    <div class="hero-mini-stats">
                        <div><strong><?= (int) $figures['services'] ?></strong><span>Services</span></div>
                        <div><strong><?= (int) $figures['brands'] ?>+</strong><span>Brands</span></div>
                        <div><strong><?= (int) $figures['technicians'] ?></strong><span>Technicians</span></div>
                    </div>
                    <p class="small text-secondary mt-3 mb-0">
                        Have an account? <a href="<?= url('auth/login.php') ?>">Sign in</a> to see every request,
                        document and charge on record.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <?php if (count($heroImages) > 1): ?>
        <div class="hero-dots" role="group" aria-label="Background images">
            <?php foreach ($heroImages as $i => $src): ?>
                <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" aria-label="Show image <?= $i + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <a class="scroll-cue" href="#welcome-video">Scroll <i class="bi bi-arrow-down"></i></a>
</section>

<!-- ========================= TRUST STRIP ========================= -->
<section class="trust-strip">
    <div class="container">
        <div class="trust-grid" data-aos="fade-up">
            <div class="trust-item">
                <span class="icon-tile sm green"><i class="bi bi-check2-circle"></i></span>
                <div><strong data-count-to="<?= (int) $figures['completed'] ?>"><?= (int) $figures['completed'] ?></strong><span>Jobs completed &amp; on record</span></div>
            </div>
            <div class="trust-item">
                <span class="icon-tile sm"><i class="bi bi-people"></i></span>
                <div><strong data-count-to="<?= (int) $figures['technicians'] ?>"><?= (int) $figures['technicians'] ?></strong><span>Active technicians</span></div>
            </div>
            <div class="trust-item">
                <span class="icon-tile sm ice"><i class="bi bi-tags"></i></span>
                <div><strong data-count-to="<?= (int) $figures['brands'] ?>"><?= (int) $figures['brands'] ?></strong><span>AC brands serviced</span></div>
            </div>
            <div class="trust-item">
                <span class="icon-tile sm warm"><i class="bi bi-clock-history"></i></span>
                <div><strong>24/7</strong><span>Online booking &amp; tracking</span></div>
            </div>
        </div>
    </div>
</section>

<!-- ========================= WELCOME VIDEO ========================= -->
<section id="welcome-video" class="section video-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5 order-lg-2" data-aos="fade-left">
                <span class="eyebrow">Welcome video &middot; 1 minute</span>
                <h2 class="section-title">Meet the centre in sixty seconds.</h2>
                <p class="section-sub mb-4">
                    See what we repair, how a request moves from booking to completion, and how you can
                    follow your job online without a single phone call.
                </p>
                <ul class="check-list mb-4">
                    <li><i class="bi bi-check-circle-fill"></i><span>Servicing, diagnosis, gas refilling, installation and maintenance</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span>A qualified, named technician assigned to every request</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span>Live status, documents and charges in your own dashboard</span></li>
                </ul>
                <a class="btn btn-primary btn-lg" href="<?= url('auth/register.php') ?>">
                    Get started <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="col-lg-7 order-lg-1" data-aos="zoom-in-up">
                <div class="video-frame">
                    <video data-welcome preload="metadata" playsinline poster="<?= e($videoPoster) ?>">
                        <source src="<?= e($videoSrc) ?>" type="<?= e($videoType) ?>">
                        Your browser cannot play this video.
                    </video>
                    <button class="video-cover" type="button" style="--poster:url('<?= e($videoPoster) ?>')"
                            aria-label="Play the welcome video: <?= e($videoTitle) ?>">
                        <span class="play-btn"><i class="bi bi-play-fill"></i></span>
                        <span class="video-meta">
                            <span class="soft-badge"><i class="bi bi-clock"></i> 1:00</span>
                            <span><?= e($videoTitle) ?></span>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================== SERVICES ========================== -->
<section id="services" class="section section-tint">
    <div class="container">
        <div class="section-head text-center" data-aos="fade-up">
            <span class="eyebrow">Our services</span>
            <h2 class="section-title">What we repair and maintain.</h2>
            <p class="section-sub">Residential, commercial and institutional units &mdash; split, window, cassette and inverter.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($serviceTypes as $i => $st): ?>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 90 ?>">
                    <div class="feature-card">
                        <span class="icon-tile <?= ['', 'ice', 'warm', 'green', 'violet', ''][$i % 6] ?>"><i class="bi bi-<?= $serviceIcons[$i % 6] ?>"></i></span>
                        <h3><?= e($st['servicetype']) ?></h3>
                        <p><?= e($st['description']) ?></p>
                        <a class="more" href="<?= url('auth/register.php') ?>">Book this service <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ======================== HOW IT WORKS ======================== -->
<section id="how-it-works" class="section">
    <div class="container">
        <div class="section-head text-center" data-aos="fade-up">
            <span class="eyebrow">How it works</span>
            <h2 class="section-title">Four steps from a reported fault to a closed job.</h2>
            <p class="section-sub">Every step is recorded, and the record stays with your equipment permanently.</p>
        </div>
        <div class="steps">
            <?php foreach ([
                ['Register &amp; request', 'Create an account and describe the unit, location and fault. Attach photos or a warranty card if you have them.'],
                ['Assignment',             'The administrator assigns a qualified technician, weighing each technician&rsquo;s current workload.'],
                ['Repair',                 'The technician records the work performed, parts used, the charge and any recommendation.'],
                ['Completion',             'The job is closed and kept, with its documents, in your permanent service history.'],
            ] as $i => [$title, $text]): ?>
                <div class="step" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                    <div class="step-num"><?= $i + 1 ?></div>
                    <h3><?= $title ?></h3>
                    <p><?= $text ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========================== FEATURES ========================== -->
<section class="section section-dark">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="eyebrow">One record for everything</span>
                <h2 class="section-title">Registers, job books and loose receipts &mdash; replaced.</h2>
                <p class="section-sub">
                    Requests, assignments, repairs, charges and documents live in one secure database:
                    searchable, countable and visible to the people who need them.
                </p>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <?php foreach ([
                        ['window-plus',    'Online requests',     'Submit and follow requests from a phone or computer.'],
                        ['folder2-open',   'Document uploads',    'Warranty cards, receipts, fault photos and service reports, kept with the job.'],
                        ['person-check',   'Fair assignment',     'Jobs allocated against each technician&rsquo;s visible workload.'],
                        ['bar-chart-line', 'Reports on demand',   'Requests, completions, technician activity and charges by date range.'],
                    ] as $i => [$icon, $title, $text]): ?>
                        <div class="col-sm-6" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                            <div class="h-100 p-4 rounded-4" style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08)">
                                <span class="icon-tile grad mb-3"><i class="bi bi-<?= $icon ?>"></i></span>
                                <h3 class="h6 text-white"><?= e($title) ?></h3>
                                <p class="small mb-0" style="color:rgba(255,255,255,.68)"><?= $text ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================== GALLERY =========================== -->
<section id="gallery" class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-aos="fade-up">
            <div>
                <span class="eyebrow">Gallery</span>
                <h2 class="section-title mb-0">On the job and in the workshop.</h2>
            </div>
            <a class="btn btn-outline-primary" href="<?= url('contact.php') ?>"><i class="bi bi-chat-dots"></i> Ask about a job</a>
        </div>
        <div class="gallery-grid">
            <?php foreach ($gallery as $i => $g):
                $shape = match ($i % 6) { 0 => ' tall', 3 => ' wide', default => '' }; ?>
                <button type="button" class="gallery-item<?= $shape ?>" data-lightbox="<?= e($g['src']) ?>"
                        data-caption="<?= e($g['caption']) ?>" data-aos="zoom-in" data-aos-delay="<?= ($i % 4) * 70 ?>">
                    <figure class="m-0 h-100">
                        <img src="<?= e($g['src']) ?>" alt="<?= e($g['caption']) ?>" loading="lazy">
                        <figcaption><?= e($g['caption']) ?></figcaption>
                    </figure>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="modal fade lightbox" id="lightbox" tabindex="-1" aria-label="Image viewer" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="text-end mb-2">
                <button type="button" class="btn btn-glass btn-icon" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
            </div>
            <img src="" alt="">
            <p class="lb-caption text-center text-white mt-3 mb-0"></p>
        </div>
    </div>
</div>

<!-- ======================== PAST CONTRACTS ======================== -->
<?php if ($contracts): ?>
<section id="past-contracts" class="section section-tint">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-aos="fade-up">
            <div>
                <span class="eyebrow">Past contracts</span>
                <h2 class="section-title mb-0">Work we have delivered.</h2>
            </div>
            <a class="btn btn-outline-primary" href="<?= url('contracts.php') ?>">View all contracts <i class="bi bi-arrow-right"></i></a>
        </div>
        <?php include __DIR__ . '/includes/_contract-cards.php'; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================ BRANDS ============================ -->
<section class="section-sm section-tint">
    <div class="container">
        <p class="text-center text-secondary fw-semibold small text-uppercase mb-4" style="letter-spacing:.14em" data-aos="fade-up">
            Brands we service
        </p>
        <div class="marquee" data-aos="fade-up">
            <div class="marquee-track">
                <?php foreach ([0, 1] as $copy): foreach ($brands as $b): ?>
                    <span class="brand-chip"<?= $copy ? ' aria-hidden="true"' : '' ?>><i class="bi bi-snow"></i> <?= e($b['brandname']) ?></span>
                <?php endforeach; endforeach; ?>
            </div>
        </div>
        <p class="text-center small text-secondary mt-4 mb-0">
            Brand not listed? Choose <strong>Other</strong> on the request form and describe the unit.
        </p>
    </div>
</section>

<!-- ========================== PARTNERS ========================== -->
<?php if ($partners): ?>
<section id="partners" class="section">
    <div class="container">
        <div class="section-head text-center" data-aos="fade-up">
            <span class="eyebrow">Partner stores &amp; suppliers</span>
            <h2 class="section-title">Parts on hand, repairs on time.</h2>
            <p class="section-sub">Parts, refrigerant and replacement units are sourced through local retailers and suppliers.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($partners as $i => $p): ?>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 80 ?>">
                    <div class="partner-card">
                        <img src="<?= url('assets/img/partner-mark.svg') ?>" alt="" class="partner-mark" aria-hidden="true">
                        <h3 class="h6 mb-1"><?= e($p['partnername']) ?></h3>
                        <?php if ($p['category']): ?><div class="partner-category"><?= e($p['category']) ?></div><?php endif; ?>
                        <?php if ($p['location']): ?>
                            <div class="small text-secondary mb-2"><i class="bi bi-geo-alt"></i> <?= e($p['location']) ?></div>
                        <?php endif; ?>
                        <?php if ((int) $p['isverified'] === 1): ?>
                            <span class="soft-badge success"><i class="bi bi-patch-check"></i> Confirmed partner</span>
                        <?php else: ?>
                            <span class="soft-badge warning">Pending confirmation</span>
                        <?php endif; ?>
                        <?php if ($p['website']): ?>
                            <div class="mt-2"><a class="small" href="<?= e($p['website']) ?>" target="_blank" rel="noopener noreferrer">Visit store <i class="bi bi-box-arrow-up-right"></i></a></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (array_filter($partners, static fn($p) => (int) $p['isverified'] === 0)): ?>
            <p class="small text-secondary text-center mt-4 mb-0">
                <i class="bi bi-info-circle"></i> Entries marked <strong>pending confirmation</strong> are listed only once a partnership is agreed.
            </p>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================= CTA ============================= -->
<section class="section pt-0">
    <div class="container">
        <div class="cta-panel" data-aos="zoom-in">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h2 class="display-6 mb-2">Not cooling? Let&rsquo;s fix it.</h2>
                    <p class="lead mb-0" style="color:rgba(255,255,255,.88)">Register in a minute and submit your first service request today.</p>
                </div>
                <div class="col-lg-5 d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a class="btn btn-light btn-lg" href="<?= url('auth/register.php') ?>"><i class="bi bi-person-plus"></i> Create an account</a>
                    <a class="btn btn-glass btn-lg" href="<?= url('contact.php') ?>"><i class="bi bi-telephone"></i> Contact us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/public-footer.php'; ?>
