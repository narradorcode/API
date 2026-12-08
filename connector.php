<?php

require_once __DIR__ . '/config.php';

function companyintegration_external_request(string $method, string $path, array $payload = []): array
{
    $config = plugin_companyintegration_config();
    $url = rtrim((string)$config['external_url'], '/');
    $apiKey = (string)$config['external_api_key'];
    $headerName = trim((string)$config['external_api_key_header']);

    if ($url === '' || $apiKey === '' || $headerName === '') {
        throw new RuntimeException('External integration is not configured.');
    }
    if (!function_exists('curl_init')) {
        throw new RuntimeException('The PHP cURL extension is required.');
    }

    $curl = curl_init($url . '/' . ltrim($path, '/'));
    $headers = [
        'Accept: application/vnd.api+json',
        'Content-Type: application/vnd.api+json',
        $headerName . ': ' . $apiKey,
    ];
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, strtoupper($method));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_TIMEOUT, max(1, (int)$config['timeout']));
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    if (in_array(strtoupper($method), ['POST', 'PATCH', 'PUT'], true)) {
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE));
    }

    $response = curl_exec($curl);
    $status = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $error = curl_error($curl);
    curl_close($curl);

    if ($response === false || $error !== '') {
        throw new RuntimeException('External request failed: ' . $error);
    }

    $decoded = json_decode((string)$response, true);
    if (!is_array($decoded)) {
        throw new RuntimeException('External service returned invalid JSON.');
    }
    if ($status < 200 || $status >= 300) {
        throw new RuntimeException('External service returned HTTP ' . $status);
    }
    return $decoded;
}
