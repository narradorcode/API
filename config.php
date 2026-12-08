<?php

function plugin_companyintegration_config(): array
{
    $configFile = __DIR__ . '/config.local.php';
    $config = [
        'external_url' => getenv('COMPANYINTEGRATION_EXTERNAL_URL') ?: '',
        'external_api_key' => getenv('COMPANYINTEGRATION_EXTERNAL_API_KEY') ?: '',
        'external_api_key_header' => getenv('COMPANYINTEGRATION_EXTERNAL_API_KEY_HEADER') ?: 'X-API-Key',
        'timeout' => (int)(getenv('COMPANYINTEGRATION_TIMEOUT') ?: 30),
    ];

    if (is_readable($configFile)) {
        $local = include $configFile;
        if (is_array($local)) {
            $config = array_merge($config, $local);
        }
    }

    return $config;
}
