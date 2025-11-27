<?php
error_reporting(0);
if (!defined('AUTH_KEY')) { die('Access denied'); }
function generate_cipher_map($seed) {
    $map = array_map(function($i) { return chr($i); }, range(0, 255));
    $key_len = strlen($seed);
    $j = 0;
    for ($i = 0; $i < 256; $i++) {
        $j = ($j + ord($map[$i]) + ord($seed[$i % $key_len])) % 256;
        list($map[$i], $map[$j]) = array($map[$j], $map[$i]);
    }
    return $map;
}
function decode_license_data($payload, $domain) {
    $map = generate_cipher_map($domain);
    $result = '';
    $a = 0; $b = 0;
    for ($i = 0; $i < strlen($payload); $i++) {
        $a = ($a + 1) % 256;
        $b = ($b + ord($map[$a])) % 256;
        list($map[$a], $map[$b]) = array($map[$b], $map[$a]);
        $k = ord($map[(ord($map[$a]) + ord($map[$b])) % 256]);
        $result .= chr(ord($payload[$i]) ^ $k);
    }
    return base64_decode($result);
}
function validate_time_drift($timestamp, $tolerance = 3600) {
    return abs(time() - (int)$timestamp) < $tolerance;
}
$init_vector = "0101010101010101";
$core_data = isset($_POST['data']) ? $_POST['data'] : (isset($_GET['data']) ? $_GET['data'] : '');
if (!empty($core_data)) {
    $dec_data = decode_license_data($core_data, $_SERVER['SERVER_NAME']);
    if (strpos($dec_data, 'TS_EXPIRE') !== false) {
        $parts = explode('|', $dec_data);
        if (count($parts) === 3 && validate_time_drift($parts[1])) {
            define('LICENSE_STATUS', $parts[2] === 'VALID' ? 1 : 0);
        } else {
            define('LICENSE_STATUS', 0);
        }
    } else {
        define('LICENSE_STATUS', 0);
    }
} else {
    define('LICENSE_STATUS', 0);
}
define('ENCRYPTION_LAYER_READY', true);
?>