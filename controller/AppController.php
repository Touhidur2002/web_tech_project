<?php
require_once __DIR__ . '/../model/Database.php';

class AppController
{
    public static function route()
    {
        $page = $_GET['page'] ?? 'index';
        $page = preg_replace('/[^a-zA-Z0-9-]/', '', $page);

        if ($page === 'index' || $page === 'role-selection') {
            self::renderPage('Role Selection', 'role-selection');
            return;
        }

        $studentId = Database::getDefaultStudentId();
        $teacherId = Database::getDefaultTeacherId();

        if ($page === 'student-dashboard') {
            self::renderPage('Student Dashboard', 'student-dashboard', [
                'dashboard' => Database::getStudentDashboard($studentId),
                'studentName' => Database::getStudentName($studentId),
            ]);
            return;
        }

        if ($page === 'student-schedule') {
            self::renderPage('Student Class Schedule', 'student-schedule', [
                'regularClasses' => Database::getStudentSchedule($studentId),
                'makeupClasses' => Database::getStudentMakeupClasses($studentId),
            ]);
            return;
        }

        if ($page === 'student-attendance') {
            self::renderPage('Student Attendance', 'student-attendance', [
                'attendance' => Database::getStudentAttendance($studentId),
            ]);
            return;
        }

        if ($page === 'student-notifications') {
            self::renderPage('Student Notifications', 'student-notifications', [
                'notifications' => Database::getStudentNotifications($studentId),
            ]);
            return;
        }

        if ($page === 'teacher-dashboard') {
            self::renderPage('Teacher Dashboard', 'teacher-dashboard', [
                'stats' => Database::getTeacherDashboard($teacherId),
                'classes' => Database::getTeacherClasses($teacherId),
                'makeupClasses' => Database::getMakeupClassesForTeacher($teacherId),
            ]);
            return;
        }

        if ($page === 'conduct-makeup-class') {
            self::renderPage('Conduct Makeup Class', 'conduct-makeup-class', [
                'makeupClasses' => Database::getMakeupClassesForTeacher($teacherId),
            ]);
            return;
        }

        if ($page === 'makeup-attendance') {
            $makeupClassId = isset($_GET['makeupClassId']) ? (int)$_GET['makeupClassId'] : 0;
            $actionError = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_id'], $_POST['status'])) {
                if (Database::saveAttendanceRecord($makeupClassId, (int)$_POST['student_id'], $_POST['status'])) {
                    header('Location: index.php?page=attendance-success');
                    exit;
                }
                $actionError = Database::getLastError();
            }
            $attendanceRows = Database::getAttendanceForClass($makeupClassId);

            self::renderPage('Makeup Attendance', 'makeup-attendance', [
                'makeupClassId' => $makeupClassId,
                'attendanceRows' => $attendanceRows,
                'error' => $actionError ?? Database::getLastError(),
            ]);
            return;
        }

        if ($page === 'admin-dashboard') {
            self::renderPage('Admin Dashboard', 'admin-dashboard', [
                'classes' => Database::getRegularClassStatus(),
            ]);
            return;
        }

        if ($page === 'schedule-regular-class') {
            $actionError = null;
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create_regular_class') {
                if (Database::createRegularClassSchedule(
                    (int)($_POST['course_id'] ?? 0),
                    (int)($_POST['teacher_id'] ?? 0),
                    (int)($_POST['room_id'] ?? 0),
                    $_POST['class_day'] ?? 'Monday',
                    $_POST['start_time'] ?? '09:00',
                    $_POST['end_time'] ?? '10:30'
                )) {
                    header('Location: index.php?page=check-class-cancellation');
                    exit;
                }
                $actionError = Database::getLastError();
            }

            self::renderPage('Schedule Regular Class', 'schedule-regular-class', [
                'courses' => Database::getAllCourses(),
                'teachers' => Database::getAllTeachers(),
                'rooms' => Database::getAllRooms(),
                'error' => $actionError ?? Database::getLastError(),
            ]);
            return;
        }

        if ($page === 'check-class-cancellation') {
            self::renderPage('Check Class Cancellation', 'check-class-cancellation', [
                'classes' => Database::getRegularClassStatus(),
            ]);
            return;
        }

        if ($page === 'select-cancellation-reason') {
            $classId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;
            self::renderPage('Select Cancellation Reason', 'select-cancellation-reason', [
                'classId' => $classId,
            ]);
            return;
        }

        if ($page === 'record-cancelled-session') {
            $classId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;
            $actionError = null;
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'record_cancel') {
                $cancelId = Database::createCancelledSession($classId, $_POST['reason'] ?? '');
                if ($cancelId) {
                    header('Location: index.php?page=create-makeup-class&cancel_id=' . $cancelId);
                    exit;
                }
                $actionError = Database::getLastError();
            }
            self::renderPage('Record Cancelled Session', 'record-cancelled-session', [
                'classId' => $classId,
                'error' => $actionError ?? Database::getLastError(),
            ]);
            return;
        }

        if ($page === 'create-makeup-class') {
            $cancelId = isset($_GET['cancel_id']) ? (int)$_GET['cancel_id'] : 0;
            $actionError = null;
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create_makeup_class') {
                $makeupClassId = Database::createMakeupClass(
                    $cancelId,
                    $_POST['class_date'] ?? date('Y-m-d'),
                    $_POST['start_time'] ?? '09:00',
                    $_POST['end_time'] ?? '10:30'
                );
                if ($makeupClassId !== false) {
                    header('Location: index.php?page=assign-teacher&makeup_class_id=' . $makeupClassId);
                    exit;
                }
                $actionError = Database::getLastError();
            }
            self::renderPage('Create Makeup Class', 'create-makeup-class', [
                'cancelId' => $cancelId,
                'error' => $actionError ?? Database::getLastError(),
            ]);
            return;
        }

        if ($page === 'assign-teacher') {
            $makeupClassId = isset($_GET['makeup_class_id']) ? (int)$_GET['makeup_class_id'] : 0;
            $actionError = null;
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'assign_teacher') {
                if (Database::assignTeacherToMakeupClass($makeupClassId, (int)($_POST['teacher_id'] ?? 0))) {
                    header('Location: index.php?page=assign-room&makeup_class_id=' . $makeupClassId);
                    exit;
                }
                $actionError = Database::getLastError();
            }
            self::renderPage('Assign Teacher', 'assign-teacher', [
                'makeupClassId' => $makeupClassId,
                'teachers' => Database::getAllTeachers(),
                'error' => $actionError ?? Database::getLastError(),
            ]);
            return;
        }

        if ($page === 'assign-room') {
            $makeupClassId = isset($_GET['makeup_class_id']) ? (int)$_GET['makeup_class_id'] : 0;
            $actionError = null;
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'assign_room') {
                if (Database::assignRoomToMakeupClass($makeupClassId, (int)($_POST['room_id'] ?? 0))) {
                    header('Location: index.php?page=notify-students&makeup_class_id=' . $makeupClassId);
                    exit;
                }
                $actionError = Database::getLastError();
            }
            self::renderPage('Assign Room', 'assign-room', [
                'makeupClassId' => $makeupClassId,
                'rooms' => Database::getAllRooms(),
                'error' => $actionError ?? Database::getLastError(),
            ]);
            return;
        }

        if ($page === 'notify-students') {
            $makeupClassId = isset($_GET['makeup_class_id']) ? (int)$_GET['makeup_class_id'] : 0;
            $actionError = null;
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'notify_students') {
                if (Database::notifyStudentsForMakeupClass($makeupClassId)) {
                    header('Location: index.php?page=notification-success&makeup_class_id=' . $makeupClassId);
                    exit;
                }
                $actionError = Database::getLastError();
            }
            self::renderPage('Notify Students', 'notify-students', [
                'makeupClassId' => $makeupClassId,
                'details' => Database::getMakeupNotificationDetails($makeupClassId),
                'error' => $actionError ?? Database::getLastError(),
            ]);
            return;
        }

        if ($page === 'notification-success') {
            $makeupClassId = isset($_GET['makeup_class_id']) ? (int)$_GET['makeup_class_id'] : 0;
            self::renderPage('Notification Success', 'notification-success', [
                'details' => Database::getMakeupNotificationDetails($makeupClassId),
            ]);
            return;
        }

        if ($page === 'regular-attendance') {
            self::renderPage('Regular Attendance', 'regular-attendance', [
                'classes' => Database::getRegularClassStatus(),
            ]);
            return;
        }

        if ($page === 'attendance-success') {
            self::renderPage('Attendance Success', 'attendance-success');
            return;
        }

        self::renderPage('Role Selection', 'role-selection');
    }

    private static function renderPage($title, $view, $variables = [])
    {
        extract($variables, EXTR_SKIP);
        $error = $error ?? Database::getLastError();
        $pageTitle = $title;
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layout.php';
    }
}
