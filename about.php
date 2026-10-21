<?php
/** Public "About Us" page. Content is editable by the administrator. */
require_once __DIR__ . '/includes/functions.php';

$page      = pageContent('aboutus');
$pageTitle = $page['pagetitle'] ?: 'About Us';
$partners  = publicPartners(8);

$hasHero = true;
$activeNav = 'about';
include __DIR__ . '/includes/public-header.php';

$headerTitle    = $page['pagetitle'] ?: 'About Us';
$headerSubtitle = ORG_NAME . ', ' . ORG_COUNTRY;
$headerIcon     = 'building';
$headerCrumb    = 'About Us';
include __DIR__ . '/includes/page-header.php';
?>

<div class="container page-body pb-5">
    <div class="card p-3 p-lg-4 mb-5" data-aos="fade-up">
    <div class="row g-5">
        <div class="col-lg-8">
            <span class="eyebrow">Who we are</span>
            <div class="fs-6 lh-lg">
                <?php foreach (preg_split('/\R{2,}/', (string) $page['pagedescription']) as $para): ?>
                    <?php if (trim($para) !== ''): ?>
                        <p><?= nl2br(e(trim($para))) ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <div class="row g-4 mt-3">
                <?php foreach ([
                    ['tools',          'Skilled technicians', 'Repairs carried out by technicians whose specialisation is on record, not chosen at random.'],
                    ['clipboard-data', 'A permanent record',  'Every fault, repair, part and charge is retained against your equipment.'],
                    ['eye',            'Visible progress',    'You can see the state of your request at any time, without telephoning.'],
                ] as [$icon, $title, $text]): ?>
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="feature-card h-100">
                            <div class="icon-tile mb-2"><i class="bi bi-<?= $icon ?>"></i></div>
                            <h2 class="h6"><?= e($title) ?></h2>
                            <p class="small text-secondary mb-0"><?= e($text) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Contact details</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex gap-3 align-items-start">
                        <i class="bi bi-envelope text-primary fs-5"></i>
                        <div><div class="small text-secondary">E-mail</div><?= e($page['email']) ?></div>
                    </li>
                    <li class="list-group-item d-flex gap-3 align-items-start">
                        <i class="bi bi-telephone text-primary fs-5"></i>
                        <div><div class="small text-secondary">Telephone</div><?= e($page['mobile']) ?></div>
                    </li>
                    <li class="list-group-item d-flex gap-3 align-items-start">
                        <i class="bi bi-geo-alt text-primary fs-5"></i>
                        <div><div class="small text-secondary">Location</div><?= e($page['address']) ?></div>
                    </li>
                </ul>
            </div>

            <div class="cta-panel p-4 text-center">
                <div>
                    <i class="bi bi-snow2 fs-1 opacity-75"></i>
                    <h2 class="h5 mt-2">Need a repair?</h2>
                    <p class="small opacity-90">
                        Register once and submit service requests you can follow from start to finish.
                    </p>
                    <a class="btn btn-light w-100" href="<?= url('auth/register.php') ?>">
                        <i class="bi bi-person-plus"></i> Register now
                    </a>
                </div>
            </div>
        </div>
    </div>
    </div>

    <?php if ($partners): ?>
        <div class="section-head text-center">
            <span class="eyebrow">Partner stores &amp; suppliers</span>
            <h2 class="section-title">Where our parts and units come from.</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($partners as $p): ?>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up">
                    <div class="partner-card h-100">
                        <img src="<?= url('assets/img/partner-mark.svg') ?>" alt="" class="partner-mark" aria-hidden="true">
                        <h3 class="h6 mb-1"><?= e($p['partnername']) ?></h3>
                        <?php if ($p['category']): ?>
                            <div class="partner-category"><?= e($p['category']) ?></div>
                        <?php endif; ?>
                        <?php if ($p['location']): ?>
                            <div class="small text-secondary mb-2"><i class="bi bi-geo-alt"></i> <?= e($p['location']) ?></div>
                        <?php endif; ?>
                        <?= (int) $p['isverified'] === 1
                            ? '<span class="soft-badge success"><i class="bi bi-patch-check"></i> Confirmed partner</span>'
                            : '<span class="soft-badge warning">Pending confirmation</span>' ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/public-footer.php'; ?>
