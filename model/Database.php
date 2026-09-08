<?php

require_once __DIR__ . '/../config.php';

class Database
{
    private static $connection = null;
    private static $lastError = null;

    public static function getConnection()
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        if (!function_exists('oci_connect')) {
            return null;
        }

        $host = DB_HOST;
        $port = DB_PORT;
        $service = DB_SERVICE;
        $username = DB_USERNAME;
        $password = DB_PASSWORD;
        $charset = 'AL32UTF8';

        $dsn = "{$host}:{$port}/{$service}";

        self::$connection = @oci_connect($username, $password, $dsn, $charset);
        if (!self::$connection) {
            $fullDsn = "(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST={$host})(PORT={$port}))(CONNECT_DATA=(SERVICE_NAME={$service})))";
            self::$connection = @oci_connect($username, $password, $fullDsn, $charset);
        }

        if (!self::$connection) {
            $error = oci_error();
            self::$lastError = $error['message'] ?? 'Oracle connection failed.';
        } else {
            self::$lastError = null;
        }

        return self::$connection;
    }

    public static function getLastError()
    {
        return self::$lastError;
    }

    public static function getAll($sql, $params = [])
    {
        $conn = self::getConnection();
        if (!$conn) {
            return [];
        }

        $statement = @oci_parse($conn, $sql);
        if (!$statement) {
            self::$lastError = oci_error($conn)['message'] ?? 'Oracle statement could not be parsed.';
            return [];
        }
        foreach (array_keys($params) as $key) {
            oci_bind_by_name($statement, $key, $params[$key]);
        }
        if (!@oci_execute($statement)) {
            self::$lastError = oci_error($statement)['message'] ?? 'Oracle query failed.';
            oci_free_statement($statement);
            return [];
        }

        $rows = [];
        while (($row = oci_fetch_assoc($statement)) !== false) {
            $rows[] = $row;
        }
        oci_free_statement($statement);
        self::$lastError = null;
        return $rows;
    }

    public static function run($sql, $params = [])
    {
        $conn = self::getConnection();
        if (!$conn) {
            return false;
        }

        $statement = @oci_parse($conn, $sql);
        if (!$statement) {
            self::$lastError = oci_error($conn)['message'] ?? 'Oracle statement could not be parsed.';
            return false;
        }
        foreach (array_keys($params) as $key) {
            oci_bind_by_name($statement, $key, $params[$key]);
        }
        $result = @oci_execute($statement);
        if (!$result) {
            self::$lastError = oci_error($statement)['message'] ?? 'Oracle write failed.';
        } else {
            self::$lastError = null;
        }
        oci_free_statement($statement);
        return $result;
    }

    public static function one($sql, $params = [])
    {
        $rows = self::getAll($sql, $params);
        return $rows[0] ?? null;
    }

    public static function getStudentName($studentId)
    {
        $row = self::one('SELECT Student_Name AS STUDENTNAME FROM Student WHERE Student_ID = :studentId', [':studentId' => $studentId]);
        return $row['STUDENTNAME'] ?? 'Student';
    }

    public static function getDefaultStudentId()
    {
        return (int)(self::one('SELECT Student_ID AS STUDENTID FROM Student ORDER BY Student_ID FETCH FIRST 1 ROW ONLY')['STUDENTID'] ?? 0);
    }

    public static function getDefaultTeacherId()
    {
        return (int)(self::one('SELECT Teacher_ID AS TEACHERID FROM Teacher ORDER BY Teacher_ID FETCH FIRST 1 ROW ONLY')['TEACHERID'] ?? 0);
    }

    public static function getStudentDashboard($studentId)
    {
        $courseSql = "SELECT COUNT(*) AS course_count FROM Enrollment WHERE Student_ID = :studentId";
        $makeupSql = "SELECT COUNT(*) AS makeup_count
                      FROM MakeupClass mc
                  JOIN CancelledSession cs ON cs.Cancel_ID = mc.Cancel_ID
                  JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
                  JOIN Enrollment e ON e.Course_ID = rcs.Course_ID
                      WHERE e.Student_ID = :studentId";
        $attSql = "SELECT NVL(ROUND(AVG(CASE WHEN a.Status = 'Present' THEN 1 ELSE 0 END) * 100, 2), 0) AS attendance_rate
                   FROM Attendance a
                   WHERE a.Student_ID = :studentId";
        $notifSql = "SELECT COUNT(*) AS notification_count
                 FROM MakeupClass mc
                 JOIN CancelledSession cs ON cs.Cancel_ID = mc.Cancel_ID
                 JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
                 JOIN Enrollment e ON e.Course_ID = rcs.Course_ID
                 WHERE e.Student_ID = :studentId AND mc.Teacher_ID IS NOT NULL AND mc.Room_ID IS NOT NULL";

        return [
            'course_count' => (int)(self::one($courseSql, [':studentId' => $studentId])['COURSE_COUNT'] ?? 0),
            'makeup_count' => (int)(self::one($makeupSql, [':studentId' => $studentId])['MAKEUP_COUNT'] ?? 0),
            'attendance_rate' => (float)(self::one($attSql, [':studentId' => $studentId])['ATTENDANCE_RATE'] ?? 0),
            'notification_count' => (int)(self::one($notifSql, [':studentId' => $studentId])['NOTIFICATION_COUNT'] ?? 0),
        ];
    }

    public static function getStudentSchedule($studentId)
    {
        $sql = "SELECT rcs.Schedule_ID AS REGULARCLASSID, c.Course_Name AS COURSENAME, t.Teacher_Name AS TEACHERNAME, rm.Room_Number AS ROOMNAME, rcs.Class_Day AS CLASSDAY, rcs.Start_Time AS STARTTIME, rcs.End_Time AS ENDTIME
                FROM RegularClassSchedule rcs
            JOIN Course c ON c.Course_ID = rcs.Course_ID
            JOIN Teacher t ON t.Teacher_ID = rcs.Teacher_ID
            JOIN Classroom rm ON rm.Room_ID = rcs.Room_ID
            JOIN Enrollment e ON e.Course_ID = c.Course_ID
            WHERE e.Student_ID = :studentId
            ORDER BY rcs.Class_Day";
        return self::getAll($sql, [':studentId' => $studentId]);
    }

    public static function getStudentMakeupClasses($studentId)
    {
        $sql = "SELECT mc.Makeup_ID AS MAKEUPCLASSID, c.Course_Name AS COURSENAME, t.Teacher_Name AS TEACHERNAME, rm.Room_Number AS ROOMNAME, mc.Makeup_Date AS CLASSDATE, mc.Start_Time AS STARTTIME, mc.End_Time AS ENDTIME
                FROM MakeupClass mc
            JOIN CancelledSession cs ON cs.Cancel_ID = mc.Cancel_ID
            JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
            JOIN Course c ON c.Course_ID = rcs.Course_ID
                JOIN Teacher t ON t.Teacher_ID = mc.Teacher_ID
                JOIN Classroom rm ON rm.Room_ID = mc.Room_ID
                JOIN Enrollment e ON e.Course_ID = c.Course_ID
                WHERE e.Student_ID = :studentId
                ORDER BY mc.Makeup_Date";
        return self::getAll($sql, [':studentId' => $studentId]);
    }

    public static function getStudentAttendance($studentId)
    {
        $sql = "SELECT a.Attendance_ID AS ATTENDANCEID, c.Course_Name AS COURSENAME, a.Attendance_Date AS ATTENDANCEDATE, a.Status
                FROM Attendance a
            JOIN MakeupClass mc ON mc.Makeup_ID = a.Makeup_ID
            JOIN CancelledSession cs ON cs.Cancel_ID = mc.Cancel_ID
            JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
            JOIN Course c ON c.Course_ID = rcs.Course_ID
            WHERE a.Student_ID = :studentId
            ORDER BY a.Attendance_Date DESC";
        return self::getAll($sql, [':studentId' => $studentId]);
    }

    public static function getStudentNotifications($studentId)
    {
        $sql = "SELECT 'Makeup class: ' || c.Course_Name || ' on ' || TO_CHAR(mc.Makeup_Date, 'YYYY-MM-DD') ||
                   ' ' || mc.Start_Time || '-' || mc.End_Time || ', Teacher: ' || t.Teacher_Name ||
                   ', Room: ' || rm.Room_Number AS NOTIFICATIONTEXT,
                   mc.Makeup_Date AS CREATEDAT, 0 AS ISREAD
            FROM MakeupClass mc
            JOIN CancelledSession cs ON cs.Cancel_ID = mc.Cancel_ID
            JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
            JOIN Course c ON c.Course_ID = rcs.Course_ID
            JOIN Teacher t ON t.Teacher_ID = mc.Teacher_ID
            JOIN Classroom rm ON rm.Room_ID = mc.Room_ID
            JOIN Enrollment e ON e.Course_ID = c.Course_ID
            WHERE e.Student_ID = :studentId
            ORDER BY mc.Makeup_Date DESC";
        return self::getAll($sql, [':studentId' => $studentId]);
    }

    public static function getTeacherDashboard($teacherId)
    {
        $todaySql = "SELECT COUNT(*) AS today_classes FROM RegularClassSchedule WHERE Teacher_ID = :teacherId AND UPPER(Class_Day) = UPPER(TRIM(TO_CHAR(SYSDATE, 'DAY')))";
        $pendingSql = "SELECT COUNT(*) AS pending_attendance
                   FROM MakeupClass mc
                   JOIN CancelledSession cs ON cs.Cancel_ID = mc.Cancel_ID
                   JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
                   JOIN Enrollment e ON e.Course_ID = rcs.Course_ID
                   LEFT JOIN Attendance a ON a.Student_ID = e.Student_ID AND a.Makeup_ID = mc.Makeup_ID
                   WHERE mc.Teacher_ID = :teacherId AND a.Attendance_ID IS NULL";
        $makeupSql = "SELECT COUNT(*) AS makeup_classes FROM MakeupClass WHERE Teacher_ID = :teacherId";
        $cancelledSql = "SELECT COUNT(*) AS cancelled_classes
                  FROM CancelledSession cs
                  JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
                  WHERE rcs.Teacher_ID = :teacherId";

        return [
            'today_classes' => (int)(self::one($todaySql, [':teacherId' => $teacherId])['TODAY_CLASSES'] ?? 0),
            'pending_attendance' => (int)(self::one($pendingSql, [':teacherId' => $teacherId])['PENDING_ATTENDANCE'] ?? 0),
            'makeup_classes' => (int)(self::one($makeupSql, [':teacherId' => $teacherId])['MAKEUP_CLASSES'] ?? 0),
            'cancelled_classes' => (int)(self::one($cancelledSql, [':teacherId' => $teacherId])['CANCELLED_CLASSES'] ?? 0),
        ];
    }

    public static function getTeacherClasses($teacherId)
    {
        $sql = "SELECT rcs.Schedule_ID AS REGULARCLASSID, c.Course_Name AS COURSENAME, rm.Room_Number AS ROOMNAME, rcs.Class_Day AS CLASSDAY, rcs.Start_Time AS STARTTIME, rcs.End_Time AS ENDTIME
                FROM RegularClassSchedule rcs
            JOIN Course c ON c.Course_ID = rcs.Course_ID
            JOIN Classroom rm ON rm.Room_ID = rcs.Room_ID
            WHERE rcs.Teacher_ID = :teacherId
            ORDER BY rcs.Class_Day";
        return self::getAll($sql, [':teacherId' => $teacherId]);
    }

    public static function getMakeupClassesForTeacher($teacherId)
    {
        $sql = "SELECT mc.Makeup_ID AS MAKEUPCLASSID, c.Course_Name AS COURSENAME, rm.Room_Number AS ROOMNAME, mc.Makeup_Date AS CLASSDATE, mc.Start_Time AS STARTTIME, mc.End_Time AS ENDTIME
                FROM MakeupClass mc
            JOIN CancelledSession cs ON cs.Cancel_ID = mc.Cancel_ID
            JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
            JOIN Course c ON c.Course_ID = rcs.Course_ID
                JOIN Classroom rm ON rm.Room_ID = mc.Room_ID
                WHERE mc.Teacher_ID = :teacherId
                ORDER BY mc.Makeup_Date DESC";
        return self::getAll($sql, [':teacherId' => $teacherId]);
    }

    public static function getAllCourses()
    {
        return self::getAll("SELECT Course_ID AS COURSEID, Course_Name AS COURSENAME FROM Course ORDER BY Course_Name");
    }

    public static function getAllTeachers()
    {
         return self::getAll("SELECT t.Teacher_ID AS TEACHERID, t.Teacher_Name AS TEACHERNAME,
                         CASE WHEN rt.Teacher_ID IS NOT NULL THEN 'Regular' ELSE 'Substitute' END AS TeacherType
                             FROM Teacher t
                     LEFT JOIN RegularTeacher rt ON rt.Teacher_ID = t.Teacher_ID
                     LEFT JOIN SubstituteTeacher st ON st.Teacher_ID = t.Teacher_ID
                     ORDER BY t.Teacher_Name");
    }

    public static function getAllRooms()
    {
        return self::getAll("SELECT Room_ID AS ROOMID, Room_Number AS ROOMNAME, Building, Capacity FROM Classroom ORDER BY Room_Number");
    }

    public static function getRegularClassStatus()
    {
        $sql = "SELECT rcs.Schedule_ID AS RegularClassID, c.Course_Name AS COURSENAME, t.Teacher_Name AS TEACHERNAME, rm.Room_Number AS ROOMNAME, rcs.Class_Day AS CLASSDAY, rcs.Start_Time AS STARTTIME, rcs.End_Time AS ENDTIME,
                   CASE WHEN cs.Cancel_ID IS NOT NULL THEN 'Cancelled' ELSE 'Active' END AS Status
                FROM RegularClassSchedule rcs
            LEFT JOIN CancelledSession cs ON cs.Schedule_ID = rcs.Schedule_ID
                JOIN Course c ON c.Course_ID = rcs.Course_ID
                JOIN Teacher t ON t.Teacher_ID = rcs.Teacher_ID
                JOIN Classroom rm ON rm.Room_ID = rcs.Room_ID
                ORDER BY rcs.Class_Day";
        return self::getAll($sql);
    }

    public static function createRegularClassSchedule($courseId, $teacherId, $roomId, $classDay, $startTime, $endTime)
    {
        $conflict = "SELECT COUNT(*) AS CONFLICTS FROM RegularClassSchedule
                 WHERE Class_Day = :classDay AND Start_Time < :endTime AND End_Time > :startTime
                 AND (Teacher_ID = :teacherId OR Room_ID = :roomId)";
        if ((int)(self::one($conflict, [':classDay' => $classDay, ':startTime' => $startTime, ':endTime' => $endTime, ':teacherId' => $teacherId, ':roomId' => $roomId])['CONFLICTS'] ?? 0) > 0) {
            self::$lastError = 'The selected teacher or room already has a class in this time slot.';
            return false;
        }
        $sql = "INSERT INTO RegularClassSchedule (Schedule_ID, Course_ID, Teacher_ID, Room_ID, Class_Day, Start_Time, End_Time)
            VALUES (seq_schedule.NEXTVAL, :courseId, :teacherId, :roomId, :classDay, :startTime, :endTime)";
        return self::run($sql, [
            ':courseId' => $courseId,
            ':teacherId' => $teacherId,
            ':roomId' => $roomId,
            ':classDay' => $classDay,
            ':startTime' => $startTime,
            ':endTime' => $endTime,
        ]);
    }

    public static function createCancelledSession($scheduleId, $reason)
    {
        if (!in_array($reason, ['Leave', 'Public Holiday', 'Exam Clash'], true)) {
            self::$lastError = 'Invalid cancellation reason.';
            return false;
        }
        if (!self::one('SELECT Schedule_ID FROM RegularClassSchedule WHERE Schedule_ID = :scheduleId', [':scheduleId' => $scheduleId])) {
            self::$lastError = 'The selected regular class schedule does not exist.';
            return false;
        }
        if (self::one('SELECT Cancel_ID FROM CancelledSession WHERE Schedule_ID = :scheduleId', [':scheduleId' => $scheduleId])) {
            self::$lastError = 'This regular class already has a cancelled session.';
            return false;
        }

        $connection = self::getConnection();
        $statement = @oci_parse($connection, 'INSERT INTO CancelledSession (Cancel_ID, Schedule_ID, Cancel_Date, Reason) VALUES (seq_cancelled_session.NEXTVAL, :scheduleId, SYSDATE, :reason) RETURNING Cancel_ID INTO :cancelId');
        if (!$statement) {
            self::$lastError = oci_error($connection)['message'] ?? 'Could not create cancelled session.';
            return false;
        }
        $cancelId = 0;
        oci_bind_by_name($statement, ':scheduleId', $scheduleId);
        oci_bind_by_name($statement, ':reason', $reason);
        oci_bind_by_name($statement, ':cancelId', $cancelId, 32);
        if (!@oci_execute($statement)) {
            self::$lastError = oci_error($statement)['message'] ?? 'Could not create cancelled session.';
            oci_free_statement($statement);
            return false;
        }
        oci_free_statement($statement);
        return (int)$cancelId;
    }

    public static function createMakeupClass($cancelId, $classDate, $startTime, $endTime)
    {
        if (!self::one('SELECT Cancel_ID FROM CancelledSession WHERE Cancel_ID = :cancelId', [':cancelId' => $cancelId])) {
            self::$lastError = 'The cancelled session does not exist.';
            return false;
        }
        if (self::one('SELECT Makeup_ID FROM MakeupClass WHERE Cancel_ID = :cancelId', [':cancelId' => $cancelId])) {
            self::$lastError = 'This cancelled session already has a makeup class.';
            return false;
        }

        $connection = self::getConnection();
        $statement = @oci_parse($connection, "INSERT INTO MakeupClass (Makeup_ID, Cancel_ID, Makeup_Date, Start_Time, End_Time) VALUES (seq_makeup_class.NEXTVAL, :cancelId, TO_DATE(:classDate, 'YYYY-MM-DD'), :startTime, :endTime) RETURNING Makeup_ID INTO :makeupId");
        if (!$statement) {
            self::$lastError = oci_error($connection)['message'] ?? 'Could not create makeup class.';
            return false;
        }
        $makeupId = 0;
        oci_bind_by_name($statement, ':cancelId', $cancelId);
        oci_bind_by_name($statement, ':classDate', $classDate);
        oci_bind_by_name($statement, ':startTime', $startTime);
        oci_bind_by_name($statement, ':endTime', $endTime);
        oci_bind_by_name($statement, ':makeupId', $makeupId, 32);
        if (!@oci_execute($statement)) {
            self::$lastError = oci_error($statement)['message'] ?? 'Could not create makeup class.';
            oci_free_statement($statement);
            return false;
        }
        oci_free_statement($statement);
        return (int)$makeupId;
    }

    public static function getMakeupClass($makeupId)
    {
         return self::one("SELECT mc.Makeup_ID AS MAKEUPID, mc.Cancel_ID AS CANCELID, mc.Makeup_Date AS MAKEUPDATE, mc.Start_Time AS STARTTIME, mc.End_Time AS ENDTIME, mc.Teacher_ID AS TEACHERID, mc.Room_ID AS ROOMID,
                         rcs.Course_ID AS COURSEID, c.Course_Name AS COURSENAME
                          FROM MakeupClass mc
                     JOIN CancelledSession cs ON cs.Cancel_ID = mc.Cancel_ID
                     JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
                     JOIN Course c ON c.Course_ID = rcs.Course_ID
                     WHERE mc.Makeup_ID = :makeupId", [':makeupId' => $makeupId]);
    }

    public static function teacherAvailable($teacherId, $makeupId)
    {
        $sql = "SELECT COUNT(*) AS CONFLICTS FROM MakeupClass mc
                WHERE mc.Teacher_ID = :teacherId AND mc.Makeup_ID <> :makeupId
                AND mc.Makeup_Date = (SELECT Makeup_Date FROM MakeupClass WHERE Makeup_ID = :makeupId)
                AND mc.Start_Time < (SELECT End_Time FROM MakeupClass WHERE Makeup_ID = :makeupId)
                AND mc.End_Time > (SELECT Start_Time FROM MakeupClass WHERE Makeup_ID = :makeupId)
                UNION ALL
                SELECT COUNT(*) FROM RegularClassSchedule rcs
                WHERE rcs.Teacher_ID = :teacherId
                AND rcs.Class_Day = TRIM((SELECT TO_CHAR(Makeup_Date, 'DAY', 'NLS_DATE_LANGUAGE=English') FROM MakeupClass WHERE Makeup_ID = :makeupId))
                AND rcs.Start_Time < (SELECT End_Time FROM MakeupClass WHERE Makeup_ID = :makeupId)
                AND rcs.End_Time > (SELECT Start_Time FROM MakeupClass WHERE Makeup_ID = :makeupId)";
        $rows = self::getAll($sql, [':teacherId' => $teacherId, ':makeupId' => $makeupId]);
        foreach ($rows as $row) {
            if ((int)($row['CONFLICTS'] ?? 0) > 0) {
                return false;
            }
        }
        return true;
    }

    public static function assignTeacherToMakeupClass($makeupId, $teacherId)
    {
        if (!self::getMakeupClass($makeupId) || !self::teacherAvailable($teacherId, $makeupId)) {
            self::$lastError = 'The selected teacher is unavailable for this makeup time.';
            return false;
        }
        return self::run('UPDATE MakeupClass SET Teacher_ID = :teacherId WHERE Makeup_ID = :makeupId', [':teacherId' => $teacherId, ':makeupId' => $makeupId]);
    }

    public static function roomAvailable($roomId, $makeupId)
    {
        $sql = "SELECT COUNT(*) AS CONFLICTS FROM MakeupClass mc
                WHERE mc.Room_ID = :roomId AND mc.Makeup_ID <> :makeupId
                AND mc.Makeup_Date = (SELECT Makeup_Date FROM MakeupClass WHERE Makeup_ID = :makeupId)
                AND mc.Start_Time < (SELECT End_Time FROM MakeupClass WHERE Makeup_ID = :makeupId)
                AND mc.End_Time > (SELECT Start_Time FROM MakeupClass WHERE Makeup_ID = :makeupId)
                UNION ALL
                SELECT COUNT(*) FROM RegularClassSchedule rcs
                WHERE rcs.Room_ID = :roomId
                AND rcs.Class_Day = TRIM((SELECT TO_CHAR(Makeup_Date, 'DAY', 'NLS_DATE_LANGUAGE=English') FROM MakeupClass WHERE Makeup_ID = :makeupId))
                AND rcs.Start_Time < (SELECT End_Time FROM MakeupClass WHERE Makeup_ID = :makeupId)
                AND rcs.End_Time > (SELECT Start_Time FROM MakeupClass WHERE Makeup_ID = :makeupId)";
        $rows = self::getAll($sql, [':roomId' => $roomId, ':makeupId' => $makeupId]);
        foreach ($rows as $row) {
            if ((int)($row['CONFLICTS'] ?? 0) > 0) {
                return false;
            }
        }
        return true;
    }

    public static function assignRoomToMakeupClass($makeupId, $roomId)
    {
        $makeup = self::getMakeupClass($makeupId);
        if (!$makeup || !$makeup['TEACHERID'] || !self::roomAvailable($roomId, $makeupId)) {
            self::$lastError = 'The selected room is unavailable or a teacher must be assigned first.';
            return false;
        }
        $enrolled = self::one("SELECT COUNT(*) AS STUDENTCOUNT
                               FROM Enrollment e
                               JOIN CancelledSession cs ON cs.Cancel_ID = (SELECT Cancel_ID FROM MakeupClass WHERE Makeup_ID = :makeupId)
                               JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
                               WHERE e.Course_ID = rcs.Course_ID", [':makeupId' => $makeupId]);
        $room = self::one('SELECT Capacity FROM Classroom WHERE Room_ID = :roomId', [':roomId' => $roomId]);
        if (!$room || (int)($enrolled['STUDENTCOUNT'] ?? 0) > (int)$room['CAPACITY']) {
            self::$lastError = 'The selected room does not have enough capacity for enrolled students.';
            return false;
        }
        return self::run('UPDATE MakeupClass SET Room_ID = :roomId WHERE Makeup_ID = :makeupId', [':roomId' => $roomId, ':makeupId' => $makeupId]);
    }

    public static function notifyStudentsForMakeupClass($makeupId)
    {
        $details = self::getMakeupNotificationDetails($makeupId);
        if (!$details) {
            self::$lastError = 'Teacher and room must be assigned before notification generation.';
            return false;
        }
        self::$lastError = null;
        return true;
    }

    public static function getMakeupNotificationDetails($makeupId)
    {
        $details = self::one("SELECT c.Course_Name AS COURSENAME, mc.Makeup_Date AS MAKEUPDATE,
                                     mc.Start_Time AS STARTTIME, mc.End_Time AS ENDTIME,
                                     t.Teacher_Name AS TEACHERNAME, rm.Room_Number AS ROOMNUMBER,
                                     rm.Building AS BUILDING, COUNT(e.Student_ID) AS STUDENTCOUNT
                              FROM MakeupClass mc
                              JOIN CancelledSession cs ON cs.Cancel_ID = mc.Cancel_ID
                              JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
                              JOIN Course c ON c.Course_ID = rcs.Course_ID
                              JOIN Teacher t ON t.Teacher_ID = mc.Teacher_ID
                              JOIN Classroom rm ON rm.Room_ID = mc.Room_ID
                              LEFT JOIN Enrollment e ON e.Course_ID = rcs.Course_ID
                              WHERE mc.Makeup_ID = :makeupId
                              GROUP BY c.Course_Name, mc.Makeup_Date, mc.Start_Time, mc.End_Time,
                                       t.Teacher_Name, rm.Room_Number, rm.Building", [':makeupId' => $makeupId]);
        if (!$details) {
            return null;
        }
        $capacity = self::one('SELECT Capacity FROM Classroom WHERE Room_ID = (SELECT Room_ID FROM MakeupClass WHERE Makeup_ID = :makeupId)', [':makeupId' => $makeupId]);
        if (!$capacity || (int)$details['STUDENTCOUNT'] > (int)$capacity['CAPACITY']) {
            self::$lastError = 'The selected room does not have enough capacity for enrolled students.';
            return null;
        }
        return $details;
    }

    public static function getAttendanceForClass($makeupClassId)
    {
        $sql = "SELECT s.Student_ID AS STUDENTID, s.Student_Name AS STUDENTNAME, NVL(a.Status, 'Pending') AS Status
                FROM Student s
                JOIN Enrollment e ON e.Student_ID = s.Student_ID
                JOIN MakeupClass mc ON mc.Makeup_ID = :makeupClassId
                JOIN CancelledSession cs ON cs.Cancel_ID = mc.Cancel_ID
                JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
                LEFT JOIN Attendance a ON a.Student_ID = s.Student_ID AND a.Makeup_ID = :makeupClassId
                WHERE e.Course_ID = rcs.Course_ID
                ORDER BY s.Student_Name";
        return self::getAll($sql, [':makeupClassId' => $makeupClassId]);
    }

    public static function saveAttendanceRecord($makeupClassId, $studentId, $status)
    {
        if (!in_array($status, ['Present', 'Absent'], true)) {
            self::$lastError = 'Attendance status must be Present or Absent.';
            return false;
        }
        $valid = self::one("SELECT e.Enrollment_ID FROM Enrollment e
                    JOIN MakeupClass mc ON mc.Makeup_ID = :makeupClassId
                    JOIN CancelledSession cs ON cs.Cancel_ID = mc.Cancel_ID
                    JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
                    WHERE e.Student_ID = :studentId AND e.Course_ID = rcs.Course_ID", [':makeupClassId' => $makeupClassId, ':studentId' => $studentId]);
        if (!$valid) {
            self::$lastError = 'The student is not enrolled in the makeup class course.';
            return false;
        }
        $existing = self::one('SELECT Attendance_ID FROM Attendance WHERE Student_ID = :studentId AND Makeup_ID = :makeupClassId', [
            ':studentId' => $studentId,
            ':makeupClassId' => $makeupClassId,
        ]);
        if ($existing) {
            return self::run('UPDATE Attendance SET Status = :status, Attendance_Date = SYSDATE WHERE Attendance_ID = :attendanceId', [
                ':status' => $status,
                ':attendanceId' => $existing['ATTENDANCE_ID'],
            ]);
        }
        return self::run('INSERT INTO Attendance (Attendance_ID, Student_ID, Makeup_ID, Attendance_Date, Status) VALUES (seq_attendance.NEXTVAL, :studentId, :makeupClassId, SYSDATE, :status)', [
            ':studentId' => $studentId,
            ':makeupClassId' => $makeupClassId,
            ':status' => $status,
        ]);
    }
}
