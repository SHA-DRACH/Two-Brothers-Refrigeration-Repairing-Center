<?php
/** Terminate the session and return to the public site. */
require_once dirname(__DIR__) . '/includes/functions.php';

logoutUser();

// A fresh session is required in order to carry the confirmation message.
session_start();
flashInfo('You have been signed out successfully.');
redirect('auth/login.php');
