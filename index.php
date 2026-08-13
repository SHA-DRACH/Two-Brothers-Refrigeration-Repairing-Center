<?php
/**
 * Public landing page.
 * Air Conditioner Repair and Maintenance Management System (ACRMS)
 * Two Brothers Refrigeration Repairing Center, Liberia
 */
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Home';

$brands       = fetchAll('SELECT brandname FROM tblbrands ORDER BY brandname LIMIT 12');
$serviceTypes = fetchAll('SELECT servicetype, description FROM tblservicetype ORDER BY id LIMIT 6');
$partners     = publicPartners();

/* Carousel slides — artwork is generated locally, so no external host is required. */
$slides = [
    [
        'image'   => 'assets/img/slide-1.svg',
        'eyebrow' => 'Air conditioning specialists',
        'title'   => 'Cool rooms, kept cool.',
        'text'    => 'Servicing, fault diagnosis and repair for split, window, cassette and inverter '
                   . 'units across homes, offices and institutions.',
        'cta'     => ['Request a service', 'auth/register.php'],
    ],
    [
        'image'   => 'assets/img/slide-2.svg',
        'eyebrow' => 'Qualified technicians',
        'title'   => 'The right technician, sent the first time.',
        'text'    => 'Every request is assigned to a named technician whose specialisation and current '
                   . 'workload are on record — not chosen from memory.',
        'cta'     => ['See how it works', '#how-it-works'],
    ],
    [
        'image'   => 'assets/img/slide-3.svg',
        'eyebrow' => 'Track it yourself',
        'title'   => 'Know exactly where your repair stands.',
        'text'    => 'Submit a request from any device and follow it from received, to assigned, to in '
                   . 'progress, to completed — without a single telephone call.',
        'cta'     => ['Track a request', 'track.php'],
    ],
    [
        'image'   => 'assets/img/slide-4.svg',
        'eyebrow' => 'Properly equipped',
        'title'   => 'Gauges, tools and parts on the bench.',
        'text'    => 'Refrigerant handling, electrical fault finding, compressor work and installation, '
                   . 'recorded in full on every job.',
        'cta'     => ['Our services', '#services'],
    ],
];

include __DIR__ . '/includes/public-header.php';
?>

<!-- ============================ HERO ============================ -->
<section class="hero hero-image">
    <div class="hero-media" aria-hidden="true"></div>
    <div class="hero-overlay" aria-hidden="true"></div>
    <div class="container hero-content">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="hero-eyebrow">
                    <i class="bi bi-geo-alt-fill"></i>
                    Two Brothers Refrigeration Repairing Center &middot; Liberia
                </span>
                <h1 class="hero-title">Air conditioner repair and maintenance, requested and tracked online.</h1>
                <p class="hero-lead">
                    Submit a service request from any device, have it assigned to a qualified technician,
                    and follow its progress from the moment it is received until the repair is completed.
                </p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <?php if (isLoggedIn() && currentRole() === 'customer'): ?>
                        <a class="btn btn-light btn-lg px-4" href="<?= url('customer/new-request.php') ?>">
                            <i class="bi bi-plus-circle"></i> Request a Service
                        </a>
                        <a class="btn btn-outline-light btn-lg px-4" href="<?= url('customer/requests.php') ?>">My Requests</a>
                    <?php else: ?>
                        <a class="btn btn-light btn-lg px-4" href="<?= url('auth/register.php') ?>">
                            <i class="bi bi-person-plus"></i> Register &amp; Request a Service
                        </a>
                        <a class="btn btn-outline-light btn-lg px-4" href="<?= url('auth/login.php') ?>">Sign In</a>
                    <?php endif; ?>
                </div>
                <ul class="hero-points">
                    <li><i class="bi bi-check-circle-fill"></i> Requests accepted at any hour</li>
                    <li><i class="bi bi-check-circle-fill"></i> A named technician on every job</li>
                    <li><i class="bi bi-check-circle-fill"></i> Charges recorded and visible to you</li>
                </ul>
            </div>

            <div class="col-lg-5">
                <div class="card track-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="track-icon"><i class="bi bi-search"></i></span>
                            <h2 class="h5 mb-0">Track a Service Request</h2>
                        </div>
                        <p class="small text-secondary">
                            Enter the service number issued when your request was submitted.
                        </p>
                        <form action="<?= url('track.php') ?>" method="get" class="d-flex gap-2">
                            <input type="text" class="form-control form-control-lg text-mono" name="servicenumber"
                                   placeholder="TB-<?= date('Y') ?>-000000" required>
                            <button class="btn btn-primary btn-lg px-3" type="submit">Track</button>
                        </form>
                        <hr>
                        <p class="small text-secondary mb-0">
                            No service number? <a href="<?= url('auth/login.php') ?>">Sign in</a> to see
                            every request on your account.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-fade" aria-hidden="true"></div>
</section>

<!-- ========================= IMAGE SLIDER ========================= -->
<section class="py-5 section-tint">
    <div class="container">
        <div id="acrmsCarousel" class="carousel slide acrms-carousel" data-bs-ride="carousel" data-bs-interval="6000">
            <div class="carousel-indicators">
                <?php foreach ($slides as $i => $s): ?>
                    <button type="button" data-bs-target="#acrmsCarousel" data-bs-slide-to="<?= $i ?>"
                            class="<?= $i === 0 ? 'active' : '' ?>"
                            <?= $i === 0 ? 'aria-current="true"' : '' ?>
                            aria-label="Slide <?= $i + 1 ?>: <?= e($s['eyebrow']) ?>"></button>
                <?php endforeach; ?>
            </div>

            <div class="carousel-inner">
                <?php foreach ($slides as $i => $s): ?>
                    <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
                        <img src="<?= url($s['image']) ?>" class="d-block w-100" alt="<?= e($s['title']) ?>">
                        <div class="carousel-caption">
                            <span class="slide-eyebrow"><?= e($s['eyebrow']) ?></span>
                            <h2 class="slide-title"><?= e($s['title']) ?></h2>
                            <p class="slide-text d-none d-md-block"><?= e($s['text']) ?></p>
                            <a class="btn btn-light btn-sm px-3"
                               href="<?= str_starts_with($s['cta'][1], '#') ? e($s['cta'][1]) : url($s['cta'][1]) ?>">
                                <?= e($s['cta'][0]) ?> <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#acrmsCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#acrmsCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

<!-- ========================== FEATURES ========================== -->
<section class="py-5">
    <div class="container">
        <div class="section-head text-center">
            <span class="section-eyebrow">What the system does</span>
            <h2 class="section-title">One record replaces registers, jobbooks and loose receipts.</h2>
            <p class="section-sub">
                Every request, assignment, repair and charge is held in one place — searchable,
                countable and visible to the people who need it.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach ([
                ['window-plus',    'Online service requests', 'Register once and submit requests directly, capturing the unit brand, service type, location and a description of the fault.'],
                ['person-plus',    'Technician assignment',   'Administrators allocate every request to a named technician against a visible record of the work each one already carries.'],
                ['activity',       'Status tracking',         'Every request moves through defined states — new, assigned, in progress, completed or cancelled — visible to you at all times.'],
                ['bar-chart-line', 'Reports on demand',       'Requests, completed services, technician activity and service charges can be reported by date range without manual counting.'],
            ] as [$icon, $title, $text]): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card h-100">
                        <div class="feature-icon mb-3"><i class="bi bi-<?= $icon ?>"></i></div>
                        <h3 class="h6"><?= e($title) ?></h3>
                        <p class="small text-secondary mb-0"><?= e($text) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ======================== HOW IT WORKS ======================== -->
<section id="how-it-works" class="py-5 section-tint border-top border-bottom">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <span class="section-eyebrow">How it works</span>
                <h2 class="section-title">Four steps from a reported fault to a closed job.</h2>
                <p class="text-secondary">
                    Nothing is left to recollection. Each step is recorded, and the record stays with your
                    equipment permanently.
                </p>
                <a class="btn btn-primary btn-lg px-4 mt-2" href="<?= url('auth/register.php') ?>">
                    <i class="bi bi-person-plus"></i> Get started
                </a>
            </div>
            <div class="col-lg-7">
                <div class="row g-4">
                    <?php foreach ([
                        ['Register and submit', 'You create an account and submit a service request describing the fault.'],
                        ['Assignment',          'The administrator reviews the request and assigns a qualified technician.'],
                        ['Repair',              'The technician performs the work and records what was done and charged.'],
                        ['Completion',          'The service is closed and kept in your permanent service history.'],
                    ] as $i => [$title, $text]): ?>
                        <div class="col-sm-6">
                            <div class="step-card h-100">
                                <div class="step-number"><?= $i + 1 ?></div>
                                <h3 class="h6 mb-1"><?= e($title) ?></h3>
                                <p class="small text-secondary mb-0"><?= e($text) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== SERVICES AND BRANDS ===================== -->
<section id="services" class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <span class="section-eyebrow">Services offered</span>
                <h2 class="section-title mb-4">What we repair and maintain.</h2>
                <div class="row g-3">
                    <?php foreach ($serviceTypes as $st): ?>
                        <div class="col-sm-6">
                            <div class="service-card h-100">
                                <div class="service-icon"><i class="bi bi-wrench-adjustable"></i></div>
                                <div>
                                    <h3 class="h6 mb-1"><?= e($st['servicetype']) ?></h3>
                                    <p class="small text-secondary mb-0"><?= e($st['description']) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <span class="section-eyebrow">Brands serviced</span>
                <h2 class="section-title mb-4">Units we work on.</h2>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($brands as $b): ?>
                        <span class="brand-chip"><?= e($b['brandname']) ?></span>
                    <?php endforeach; ?>
                </div>
                <div class="alert alert-primary mt-4 mb-0 small">
                    <i class="bi bi-info-circle"></i>
                    Do not see your brand? Select <strong>Other</strong> on the request form and describe
                    the unit in the problem description.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================== PARTNERS ========================== -->
<?php if ($partners): ?>
<section id="partners" class="py-5 section-tint border-top">
    <div class="container">
        <div class="section-head text-center">
            <span class="section-eyebrow">Partner stores &amp; suppliers</span>
            <h2 class="section-title">Working with stores across Monrovia and Liberia.</h2>
            <p class="section-sub">
                Parts, refrigerant and replacement units are sourced through local retailers and
                suppliers, so repairs are not held up waiting for components.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach ($partners as $p): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="partner-card h-100">
                        <img src="<?= url('assets/img/partner-mark.svg') ?>" alt="" class="partner-mark" aria-hidden="true">
                        <h3 class="h6 mb-1"><?= e($p['partnername']) ?></h3>
                        <?php if ($p['category']): ?>
                            <div class="partner-category"><?= e($p['category']) ?></div>
                        <?php endif; ?>
                        <?php if ($p['location']): ?>
                            <div class="small text-secondary mb-2">
                                <i class="bi bi-geo-alt"></i> <?= e($p['location']) ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($p['description']): ?>
                            <p class="small text-secondary mb-2"><?= e($p['description']) ?></p>
                        <?php endif; ?>
                        <?php if ((int) $p['isverified'] === 1): ?>
                            <span class="badge text-bg-success"><i class="bi bi-patch-check"></i> Confirmed partner</span>
                        <?php else: ?>
                            <span class="badge text-bg-warning">Pending confirmation</span>
                        <?php endif; ?>
                        <?php if ($p['website']): ?>
                            <div class="mt-2">
                                <a class="small" href="<?= e($p['website']) ?>" target="_blank" rel="noopener noreferrer">
                                    Visit store <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php
        $anyPending = array_filter($partners, static fn($p) => (int) $p['isverified'] === 0);
        if ($anyPending): ?>
            <div class="alert alert-secondary small mt-4 mb-0">
                <i class="bi bi-info-circle"></i>
                Entries marked <strong>pending confirmation</strong> are placeholders. A store is listed as a
                confirmed partner only once the partnership has been agreed with that store.
            </div>
        <?php endif; ?>

        <div class="text-center mt-4">
            <p class="small text-secondary mb-2">Are you a store or supplier who would like to work with us?</p>
            <a class="btn btn-outline-primary" href="<?= url('contact.php') ?>">
                <i class="bi bi-envelope"></i> Get in touch
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================= CTA ============================= -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="h1 mb-3">Not cooling? Let's fix it.</h2>
        <p class="lead mb-4 opacity-90">
            Register in a minute and submit your first service request today.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a class="btn btn-light btn-lg px-4" href="<?= url('auth/register.php') ?>">
                <i class="bi bi-person-plus"></i> Create an account
            </a>
            <a class="btn btn-outline-light btn-lg px-4" href="<?= url('contact.php') ?>">
                <i class="bi bi-telephone"></i> Contact the centre
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/public-footer.php'; ?>
