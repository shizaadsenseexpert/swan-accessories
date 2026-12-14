<?php
// Loads the site settings. includes/config.php is used when it exists, but
// deploys never upload it (so the server's own copy is kept), which means a
// brand-new server has none. These defaults keep the site working there.

if (is_file(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
}

$swanDefaults = [
    'SITE_NAME'            => 'Swan Accessories',
    'SITE_TAGLINE'         => 'Timeless pieces, everyday grace.',
    'SITE_CURRENCY_SYMBOL' => 'Rs. ',
    'DELIVERY_FEE'         => 200,
    'FREE_DELIVERY_MIN'    => 2500,
    'SITE_PHONE_DISPLAY'   => '0342-4533765',
    'SITE_WHATSAPP_NUMBER' => '923424533765',
    'SITE_EMAIL'           => 'muhammadqandeel854@gmail.com',
    'SITE_FACEBOOK_URL'    => '',
    'SITE_INSTAGRAM_URL'   => 'https://www.instagram.com/swanaccessories.pk/',
    'ADMIN_USERNAME'       => 'admin',
    'ADMIN_PASSWORD_HASH'  => '$2y$10$ymbBtYEh8J9Dtr5K1lfuheBlTME.ptd2DDOFsTYYSgr/Y8Hdtf7ke',
    'BASE_PATH'            => dirname(__DIR__),
];
foreach ($swanDefaults as $name => $value) {
    if (!defined($name)) define($name, $value);
}
unset($swanDefaults, $name, $value);

if (!defined('DB_PATH')) define('DB_PATH', BASE_PATH . '/data/store.sqlite');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
