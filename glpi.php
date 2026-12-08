<?php

define('COMPANYINTEGRATION_VERSION', '0.1.0');

function plugin_init_companyintegration(): void
{
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['companyintegration'] = true;
}

function plugin_version_companyintegration(): array
{
    return [
        'name'    => 'Company Integration',
        'version' => COMPANYINTEGRATION_VERSION,
    ];
}