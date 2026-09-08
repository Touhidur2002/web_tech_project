<?php
require_once __DIR__ . '/../config.php';

function getDbConnection()
{
    return db_connect();
}

function getStatusLabel($status)
{
    $status = strtolower((string) $status);

    $map = [
        'present' => 'Present',
        'absent' => 'Absent',
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    return $map[$status] ?? ucfirst($status);
}
