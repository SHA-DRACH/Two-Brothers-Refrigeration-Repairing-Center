<?php
/**
 * Administrator: live search across service requests.
 * Results are fetched by AJAX from ajax/search-requests.php so that the
 * page is not reloaded on every keystroke.
 */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$pageTitle  = 'Search Service Requests';
$activeMenu = 'search';

include dirname(__DIR__) . '/includes/panel-header.php';
?>

<div class="card mb-3">
    <div class="card-body">
        <label class="form-label" for="liveSearch">
            Search by service number, customer name, e-mail address, telephone number or service location
        </label>
        <div class="input-group input-group-lg">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" id="liveSearch" value="<?= e(get('q')) ?>" data-scope="admin"
                   placeholder="e.g. TB-<?= date('Y') ?>-000123, or a customer name" autofocus>
        </div>
        <div class="form-text">
            Results appear as you type. At least two characters are required.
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
