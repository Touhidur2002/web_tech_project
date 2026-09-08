<?php

date_default_timezone_set('Asia/Dhaka');

define('APP_NAME', 'AIUB Makeup-Class Management');
define('DB_HOST', 'localhost');
define('DB_PORT', '1521');
define('DB_SERVICE', 'ORCLPDB1');
define('DB_USERNAME', 'SCOTT');
define('DB_PASSWORD', 'tiger');

function isOracleAvailable(): bool
{
    return function_exists('oci_connect');
}

function db_connect()
{
    if (!isOracleAvailable()) {
        return false;
    }

    $dsn = DB_HOST . ':' . DB_PORT . '/' . DB_SERVICE;

    return @oci_connect(DB_USERNAME, DB_PASSWORD, $dsn, 'AL32UTF8');
}
