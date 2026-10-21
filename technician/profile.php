<?php
/** Technician: view and update own profile. */
$role   = 'technician';
$table  = 'tbltechnician';
$fields = [
    'techname'       => ['Full name',        'text',     true,  100, ''],
    'email'          => ['E-mail address',   'email',    true,  120, 'Used to sign in and to recover the password.'],
    'mobile'         => ['Telephone number', 'tel',      true,  20,  ''],
    'specialization' => ['Specialisation',   'text',     false, 150, 'The types of work you are qualified for.'],
    'address'        => ['Address',          'textarea', false, 255, ''],
];

$avatarEnabled = true;   // profile picture shown in the sidebar and top bar

require dirname(__DIR__) . '/includes/_profile.php';
