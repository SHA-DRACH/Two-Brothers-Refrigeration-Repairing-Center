<?php
/** Documents: upload, view, download and delete documents. */
require_once dirname(__DIR__) . '/includes/functions.php';
requireRole('admin');

$pageTitle  = 'Documents';
$activeMenu = 'documents';

include dirname(__DIR__) . '/includes/_documents-page.php';
