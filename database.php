<?php

function plugin_companyintegration_database()
{
    global $DB;

    try {
        if (isset($DB) && is_object($DB)) {
            return $DB;
        }
        throw new RuntimeException('The GLPI database connection is not available.');
    } catch (Throwable $exception) {
        error_log($exception->getMessage());
        throw $exception;
    }
}
