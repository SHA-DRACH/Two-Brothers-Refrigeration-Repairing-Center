<?php
/** Sidebar link list. Included twice (fixed sidebar and offcanvas). */
/** @var array $menu */
/** @var string $activeMenu */
?>
<ul class="nav flex-column p-2">
    <?php foreach ($menu as [$key, $label, $icon, $path]): ?>
        <li class="nav-item">
            <a class="nav-link<?= $activeMenu === $key ? ' active' : '' ?>" href="<?= url($path) ?>">
                <i class="bi bi-<?= e($icon) ?>"></i>
                <span><?= e($label) ?></span>
            </a>
        </li>
    <?php endforeach; ?>
    <li class="nav-item mt-2 pt-2 border-top">
        <a class="nav-link" href="<?= url('index.php') ?>"><i class="bi bi-house"></i> <span>Public Site</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link text-danger" href="<?= url('auth/logout.php') ?>">
            <i class="bi bi-box-arrow-right"></i> <span>Sign Out</span>
        </a>
    </li>
</ul>
