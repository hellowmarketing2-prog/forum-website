<?php
// Google reCAPTCHA v2 Keys
// Get your keys from: https://www.google.com/recaptcha/admin
define('RECAPTCHA_SITE_KEY',   '6LfRX4ssAAAAAOHGAMqBr-dmRaHARUJ0VU4Rmecx');
define('RECAPTCHA_SECRET_KEY', '6LfRX4ssAAAAAHANGXVcArrB-Afw-E_KaHwS93U7');

function verifyRecaptcha($response) {
    if (empty($response)) return false;

    $url  = 'https://www.google.com/recaptcha/api/siteverify';
    $data = http_build_query([
        'secret'   => RECAPTCHA_SECRET_KEY,
        'response' => $response,
        'remoteip' => $_SERVER['REMOTE_ADDR']
    ]);

    // Use cURL (more reliable on XAMPP/localhost)
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // needed on localhost
    $result = curl_exec($ch);
    curl_close($ch);

    $json = json_decode($result, true);
    return $json['success'] ?? false;
}
?>
