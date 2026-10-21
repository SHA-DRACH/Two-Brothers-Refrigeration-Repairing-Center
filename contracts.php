<?php
/** Public "Past Contracts" page: completed contracts with their photographs. */
require_once __DIR__ . '/includes/uploads.php';

$pageTitle = 'Past Contracts';
$hasHero   = true;
$activeNav = 'contracts';

$sector    = in_array(get('sector'), CONTRACT_SECTORS, true) ? get('sector') : '';
$contracts = contractsWithImages(true, 100, $sector);
$sectors   = array_values(array_unique(array_filter(array_map(
    static fn($c) => $c['sector'], contractsWithImages(true, 500)))));
$photoCount = array_sum(array_map(static fn($c) => count($c['images']), $contracts));

include __DIR__ . '/includes/public-header.php';

$headerTitle    = 'Past Contracts';
$headerSubtitle = 'A record of installation, servicing and repair contracts completed by ' . ORG_NAME . '.';
$headerIcon     = 'briefcase';
$headerCrumb    = 'Past Contracts';
include __DIR__ . '/includes/page-header.php';
?>

<div class="container page-body pb-5">
    <div class="card p-3 mb-4 d-flex flex-row flex-wrap align-items-center gap-2" data-aos="fade-up">
        <span class="small fw-semibold text-secondary me-1"><i class="bi bi-funnel"></i> Sector:</span>
        <a class="btn btn-sm <?= $sector === '' ? 'btn-primary' : 'btn-outline-secondary' ?>" href="<?= url('contracts.php') ?>">All</a>
        <?php foreach ($sectors as $s): ?>
            <a class="btn btn-sm <?= $sector === $s ? 'btn-primary' : 'btn-outline-secondary' ?>"
               href="<?= url('contracts.php?sector=' . rawurlencode($s)) ?>"><?= e($s) ?></a>
        <?php endforeach; ?>
        <span class="ms-auto small text-secondary"><?= count($contracts) ?> contract<?= count($contracts) === 1 ? '' : 's' ?> &middot; <?= (int) $photoCount ?> photos</span>
    </div>

    <?php if (!$contracts): ?>
        <div class="card empty-state" data-aos="fade-up">
            <span class="icon-tile"><i class="bi bi-briefcase"></i></span>
            <h3>Contract photos are on their way</h3>
            <p class="small mb-3">Photographs of completed contracts will be published here soon.</p>
            <a class="btn btn-primary btn-sm mx-auto" href="<?= url('contact.php') ?>"><i class="bi bi-chat-dots"></i> Ask about our past work</a>
        </div>
    <?php else: ?>
        <?php include __DIR__ . '/includes/_contract-cards.php'; ?>
    <?php endif; ?>

    <div class="cta-panel mt-5" data-aos="zoom-in">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <h2 class="h3 mb-1">Planning an installation or a maintenance contract?</h2>
                <p class="mb-0" style="color:rgba(255,255,255,.85)">Homes, offices, clinics, schools and hotels &mdash; tell us what you need.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a class="btn btn-light btn-lg" href="<?= url('contact.php') ?>"><i class="bi bi-envelope"></i> Request a quotation</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/public-footer.php'; ?>
