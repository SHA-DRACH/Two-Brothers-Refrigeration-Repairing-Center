<?php
/**
 * Cards for past contracts plus the photo viewer they open.
 * Expects $contracts from contractsWithImages(). The viewer modal is
 * printed once per page.
 */
require_once __DIR__ . '/uploads.php';
?>
<div class="row g-4">
    <?php foreach ($contracts as $i => $c):
        $cover = $c['images'][0]['storedname'] ?? null;
        $payload = [
            'title'    => $c['title'],
            'meta'     => implode(' · ', array_filter([$c['client'], $c['sector'], $c['location'],
                                                       $c['completiondate'] ? 'Completed ' . fmtDate($c['completiondate']) : null])),
            'text'     => (string) $c['description'],
            'images'   => array_map(static fn($img) => ['src' => mediaUrl($img['storedname']), 'caption' => (string) $img['caption']], $c['images']),
        ]; ?>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 90 ?>">
            <article class="contract-card">
                <button type="button" class="contract-cover" data-contract='<?= e(json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>'
                        aria-label="View photos of <?= e($c['title']) ?>"
                        <?= $cover ? 'style="background-image:url(\'' . e(mediaUrl($cover)) . '\')"' : '' ?>>
                    <?php if (!$cover): ?><i class="bi bi-image"></i><?php endif; ?>
                    <span class="contract-count"><i class="bi bi-images"></i> <?= count($c['images']) ?> photo<?= count($c['images']) === 1 ? '' : 's' ?></span>
                    <span class="contract-view"><i class="bi bi-arrows-fullscreen"></i> View photos</span>
                </button>
                <div class="contract-body">
                    <?php if ($c['sector']): ?><span class="partner-category"><?= e($c['sector']) ?></span><?php endif; ?>
                    <h3><?= e($c['title']) ?></h3>
                    <div class="contract-meta">
                        <?php if ($c['client']): ?><span><i class="bi bi-building"></i> <?= e($c['client']) ?></span><?php endif; ?>
                        <?php if ($c['location']): ?><span><i class="bi bi-geo-alt"></i> <?= e($c['location']) ?></span><?php endif; ?>
                        <?php if ($c['completiondate']): ?><span><i class="bi bi-calendar-check"></i> <?= e(fmtDate($c['completiondate'])) ?></span><?php endif; ?>
                    </div>
                    <?php if ($c['description']): ?>
                        <p><?= e(mb_strimwidth((string) $c['description'], 0, 160, '…')) ?></p>
                    <?php endif; ?>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<?php if (empty($GLOBALS['__contractViewerPrinted'])): $GLOBALS['__contractViewerPrinted'] = true; ?>
<div class="modal fade" id="contractViewer" tabindex="-1" aria-labelledby="contractViewerTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content overflow-hidden">
            <div class="row g-0">
                <div class="col-lg-8 bg-dark">
                    <div id="contractCarousel" class="carousel slide h-100" data-bs-interval="false">
                        <div class="carousel-inner h-100"></div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#contractCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Previous photo</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#contractCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next photo</span>
                        </button>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="p-4 h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h2 class="h5 mb-0" id="contractViewerTitle"></h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="small text-secondary mb-3 cv-meta"></div>
                        <p class="small cv-text mb-3" style="white-space:pre-line"></p>
                        <div class="cv-thumbs d-flex flex-wrap gap-2 mt-auto"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
