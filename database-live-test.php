<?php
require __DIR__ . '/model/Database.php';

$results = [];
$connection = Database::getConnection();

if (!$connection) {
    $error = oci_error();
    $results['connection'] = [
        'status' => 'FAILED',
        'value' => $error['message'] ?? 'Database::getConnection() returned null.',
    ];
} else {
    $results['connection'] = [
        'status' => 'OK',
        'value' => 'Apache PHP loaded OCI8 and connected through model/Database.php.',
    ];

    foreach ([
        'Oracle server date' => 'SELECT SYSDATE AS SERVER_DATE FROM DUAL',
        'Department row count' => 'SELECT COUNT(*) AS DEPARTMENT_COUNT FROM Department',
        'Course row count' => 'SELECT COUNT(*) AS COURSE_COUNT FROM Course',
        'Teacher row count' => 'SELECT COUNT(*) AS TEACHER_COUNT FROM Teacher',
        'Student row count' => 'SELECT COUNT(*) AS STUDENT_COUNT FROM Student',
        'Enrollment row count' => 'SELECT COUNT(*) AS ENROLLMENT_COUNT FROM Enrollment',
        'Schedule row count' => 'SELECT COUNT(*) AS SCHEDULE_COUNT FROM RegularClassSchedule',
        'Cancelled session row count' => 'SELECT COUNT(*) AS CANCELLED_COUNT FROM CancelledSession',
        'Makeup class row count' => 'SELECT COUNT(*) AS MAKEUP_COUNT FROM MakeupClass',
        'Attendance row count' => 'SELECT COUNT(*) AS ATTENDANCE_COUNT FROM Attendance',
    ] as $label => $sql) {
        $statement = oci_parse($connection, $sql);
        if (!$statement || !oci_execute($statement)) {
            $error = oci_error($statement ?: $connection);
            $results[$label] = [
                'status' => 'FAILED',
                'value' => $error['message'] ?? 'Oracle query failed.',
            ];
            continue;
        }

        $row = oci_fetch_assoc($statement);
        $results[$label] = [
            'status' => 'OK',
            'value' => $row ? implode(' | ', array_map('strval', $row)) : 'No row returned.',
        ];
        oci_free_statement($statement);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MCMS Live Oracle Test</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; }
        table { border-collapse: collapse; min-width: 42rem; }
        th, td { border: 1px solid #ccc; padding: .75rem; text-align: left; }
        .ok { color: #176b35; }
        .failed { color: #a32121; }
    </style>
</head>
<body>
    <h1>MCMS Live Oracle Validation</h1>
    <p>Loaded through Apache from the same project model.</p>
    <table>
        <thead>
            <tr><th>Check</th><th>Status</th><th>Result</th></tr>
        </thead>
        <tbody>
            <?php foreach ($results as $label => $result): ?>
                <tr>
                    <th><?= htmlspecialchars($label) ?></th>
                    <td class="<?= strtolower($result['status']) ?>"><?= htmlspecialchars($result['status']) ?></td>
                    <td><?= htmlspecialchars($result['value']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>