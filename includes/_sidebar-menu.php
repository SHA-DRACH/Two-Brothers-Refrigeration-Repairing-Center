<?php
/** Sidebar link list, grouped. */
/** @var array $menu */
/** @var string $activeMenu */
/** @var array $menuCounts */
?>
<nav class="nav flex-column">
    <?php foreach ($menu as $entry): ?>
        <?php if (is_string($entry)): ?>
            <div class="sb-label"><?= e($entry) ?></div>
            <?php continue; ?>
        <?php endif; ?>
        <?php [$key, $label, $icon, $path] = $entry; ?>
        <a class="nav-link<?= $activeMenu === $key ? ' active' : '' ?>" href="<?= url($path) ?>"
           <?= $activeMenu === $key ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-<?= e($icon) ?>"></i>
            <span><?= e($label) ?></span>
            <?php if (!empty($menuCounts[$key])): ?>
                <span class="count"><?= (int) $menuCounts[$key] ?></span>
            <?php endif; ?>
        </a>
    <?php endforeach; ?>
    <div class="sb-label">Site</div>
    <a class="nav-link" href="<?= url('index.php') ?>"><i class="bi bi-globe2"></i> <span>Public Site</span></a>
</nav>
