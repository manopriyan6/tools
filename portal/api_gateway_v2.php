<?php
error_reporting(0);
if (!defined('AUTH_KEY')) { die('Access denied'); }
function send_secure_request($endpoint, $payload, $token) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://secure.api.com/v2/" . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "X-Auth-Token: " . $token,
        "User-Agent: SecureGateway/2.1",
        "Content-Type: application/x-www-form-urlencoded"
    ]);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);
    if ($http_code === 200 && empty($curl_error)) {
        return json_decode($response, true);
    }
    return ['error' => 'API_FAIL', 'code' => $http_code, 'curl' => $curl_error];
}
function process_api_response($data) {
    if (isset($data['status']) && $data['status'] === 'success') {
        $processed_data = [];
        foreach ($data['results'] as $key => $value) {
            $hash = hash('sha256', $key . time());
            $processed_data[$hash] = $value;
        }
        return $processed_data;
    }
    return ['error' => 'RESPONSE_INVALID', 'details' => $data];
}
$api_token = 'FAKE_SECURE_TOKEN_2025';
$service_id = isset($_GET['service']) ? sanitize_tool_name($_GET['service']) : 'default';
$user_session_id = session_id();
$request_payload = [
    'session' => $user_session_id,
    'service' => $service_id,
    'ip' => $_SERVER['REMOTE_ADDR'],
    'timestamp' => time()
];
$api_response = send_secure_request('fetch/' . $service_id, $request_payload, $api_token);
$gateway_response = process_api_response($api_response);
define('GATEWAY_RESPONSE_CODE', isset($api_response['code']) ? $api_response['code'] : 200);
?>