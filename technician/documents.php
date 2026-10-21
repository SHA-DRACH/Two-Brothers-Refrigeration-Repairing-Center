<?php
/** Job Documents: upload, view, download and delete documents. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('technician');

$pageTitle  = 'Job Documents';
$activeMenu = 'documents';

include dirname(__DIR__) . '/includes/_documents-page.php';
