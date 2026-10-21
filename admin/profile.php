<?php
/** Administrator: view and update own profile. */
$role   = 'admin';
$table  = 'tbladmin';
$fields = [
    // column      => [label, input type, required, maxlength, help text]
    'adminname'    => ['Full name',        'text',  true,  100, ''],
    'username'     => ['Username',         'text',  true,  50,  'May be used instead of the e-mail address to sign in.'],
    'email'        => ['E-mail address',   'email', true,  120, 'Used to sign in and to recover the password.'],
    'mobile'       => ['Telephone number', 'tel',   false, 20,  ''],
];

$avatarEnabled = true;   // profile picture shown in the sidebar and top bar

require dirname(__DIR__) . '/includes/_profile.php';
