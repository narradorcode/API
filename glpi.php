<?php

define('COMPANYINTEGRATION_VERSION', '0.1.0');

function plugin_init_companyintegration(): void
{
    // Register plugin hooks and services after the GLPI version is confirmed.
}

function plugin_version_companyintegration(): array
{
    return [
        'name'    => 'Company Integration',
        'version' => COMPANYINTEGRATION_VERSION,
    ];
}