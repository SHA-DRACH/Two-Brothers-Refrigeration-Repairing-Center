<?php
/**
 * Technician: search own assignments by service number.
 * Results are restricted server-side to the signed-in technician.
 */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('technician');

$pageTitle  = 'Search';
$activeMenu = 'search';

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="card mb-3">
    <div class="card-body">
        <label class="form-label" for="liveSearch">
            Search your assigned services by service number, customer name or location
        </label>
        <div class="input-group input-group-lg">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" id="liveSearch" value="<?= e(get('q')) ?>" data-scope="technician"
                   placeholder="e.g. TB-<?= date('Y') ?>-000123" autofocus>
        </div>
        <div class="form-text">
            Only service requests assigned to you are searched. At least two characters are required.
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Results</div>
    <div class="card-body" id="liveSearchResults">
        <p class="text-secondary small mb-0">Type at least two characters to search.</p>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/panel-footer.php'; ?>
