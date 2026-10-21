<?php
/** Customer: view and update own profile. */
$role   = 'customer';
$table  = 'tblusers';
$fields = [
    'fullname' => ['Full name',        'text',     true,  100, ''],
    'email'    => ['E-mail address',   'email',    true,  120, 'Used to sign in and to recover the password.'],
    'mobile'   => ['Telephone number', 'tel',      true,  20,  ''],
    'city'     => ['City / Town',      'text',     false, 80,  ''],
    'address'  => ['Address',          'textarea', false, 255, 'Used to pre-fill the service location on new requests.'],
];

$avatarEnabled = true;   // profile picture shown in the sidebar and top bar

require dirname(__DIR__) . '/includes/_profile.php';
