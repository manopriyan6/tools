<?php
error_reporting(0);
if (!defined('AUTH_KEY')) { die('Access denied'); }
function validate_url($url) {
    $pattern = '/^https?:\/\/([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}(:\d+)?(\/\S*)?$/i';
    return preg_match($pattern, $url) === 1;
}
function validate_json_syntax($json_data) {
    json_decode($json_data);
    return json_last_error() === JSON_ERROR_NONE;
}
function sanitize_data_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}
function check_cookie_strength($cookie_string) {
    $length = strlen($cookie_string);
    $has_number = preg_match('/[0-9]/', $cookie_string);
    $has_alpha = preg_match('/[a-zA-Z]/', $cookie_string);
    return $length > 50 && $has_number && $has_alpha;
}
$input_url = isset($_POST['tool_url']) ? sanitize_data_input($_POST['tool_url']) : '';
$input_cookies = isset($_POST['tool_cookies']) ? sanitize_data_input($_POST['tool_cookies']) : '';
$url_valid = validate_url($input_url);
$cookies_valid = validate_json_syntax($input_cookies);
$cookies_strong = check_cookie_strength($input_cookies);
if ($url_valid && $cookies_valid && $cookies_strong) {
    define('INPUT_VALID', true);
} else {
    define('INPUT_VALID', false);
    $validation_errors = [];
    if (!$url_valid) $validation_errors[] = 'URL format invalid.';
    if (!$cookies_valid) $validation_errors[] = 'Cookies JSON syntax error.';
    if (!$cookies_strong) $validation_errors[] = 'Cookies too short or weak.';
}
?>