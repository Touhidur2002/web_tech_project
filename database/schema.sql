-- MCMS Oracle schema for SCOTT in ORCLPDB1.
-- Notification is intentionally omitted: it is a workflow gap in the official core schema.

BEGIN
    FOR object_name IN (
        SELECT object_name, object_type
        FROM user_objects
        WHERE object_name IN (
            'ATTENDANCE', 'MAKEUPCLASS', 'CANCELLEDSESSION', 'REGULARCLASSSCHEDULE',
            'ENROLLMENT', 'CLASSROOM', 'STUDENT', 'SUBSTITUTETEACHER', 'REGULARTEACHER',
            'TEACHER', 'COURSE', 'SEMESTER', 'DEPARTMENT'
        )
        AND object_type IN ('TABLE', 'VIEW')
    ) LOOP
        BEGIN
            EXECUTE IMMEDIATE 'DROP ' || object_name.object_type || ' ' || object_name.object_name ||
                              CASE WHEN object_name.object_type = 'TABLE' THEN ' CASCADE CONSTRAINTS PURGE' ELSE '' END;
        EXCEPTION
            WHEN OTHERS THEN
                IF SQLCODE != -942 THEN RAISE; END IF;
        END;
    END LOOP;
END;
/

BEGIN
    FOR sequence_name IN (
        SELECT sequence_name
        FROM user_sequences
        WHERE sequence_name IN (
            'SEQ_ATTENDANCE', 'SEQ_MAKEUP_CLASS', 'SEQ_CANCELLED_SESSION', 'SEQ_SCHEDULE',
            'SEQ_ENROLLMENT', 'SEQ_ROOM', 'SEQ_STUDENT', 'SEQ_SUBSTITUTE_TEACHER',
            'SEQ_REGULAR_TEACHER', 'SEQ_TEACHER', 'SEQ_COURSE', 'SEQ_SEMESTER', 'SEQ_DEPARTMENT'
        )
    ) LOOP
        EXECUTE IMMEDIATE 'DROP SEQUENCE ' || sequence_name.sequence_name;
    END LOOP;
END;
/

CREATE SEQUENCE seq_department START WITH 1 INCREMENT BY 1 NOCACHE;
CREATE SEQUENCE seq_semester START WITH 1 INCREMENT BY 1 NOCACHE;
CREATE SEQUENCE seq_course START WITH 1 INCREMENT BY 1 NOCACHE;
CREATE SEQUENCE seq_teacher START WITH 1 INCREMENT BY 1 NOCACHE;
CREATE SEQUENCE seq_regular_teacher START WITH 1 INCREMENT BY 1 NOCACHE;
CREATE SEQUENCE seq_substitute_teacher START WITH 1 INCREMENT BY 1 NOCACHE;
CREATE SEQUENCE seq_student START WITH 1 INCREMENT BY 1 NOCACHE;
CREATE SEQUENCE seq_room START WITH 1 INCREMENT BY 1 NOCACHE;
CREATE SEQUENCE seq_schedule START WITH 1 INCREMENT BY 1 NOCACHE;
CREATE SEQUENCE seq_cancelled_session START WITH 1 INCREMENT BY 1 NOCACHE;
CREATE SEQUENCE seq_makeup_class START WITH 1 INCREMENT BY 1 NOCACHE;
CREATE SEQUENCE seq_enrollment START WITH 1 INCREMENT BY 1 NOCACHE;
CREATE SEQUENCE seq_attendance START WITH 1 INCREMENT BY 1 NOCACHE;

CREATE TABLE Department (
    Department_ID NUMBER PRIMARY KEY,
    Department_Name VARCHAR2(100) NOT NULL UNIQUE,
    Office_Location VARCHAR2(200),
    Contact_Number VARCHAR2(30)
);

CREATE TABLE Semester (
    Semester_ID NUMBER PRIMARY KEY,
    Semester_Name VARCHAR2(100) NOT NULL UNIQUE
);

CREATE TABLE Course (
    Course_ID NUMBER PRIMARY KEY,
    Course_Name VARCHAR2(150) NOT NULL,
    Credit NUMBER(3,1) NOT NULL CHECK (Credit > 0),
    Department_ID NUMBER NOT NULL,
    CONSTRAINT fk_course_department FOREIGN KEY (Department_ID) REFERENCES Department (Department_ID),
    CONSTRAINT uq_course_department_name UNIQUE (Department_ID, Course_Name)
);

CREATE TABLE Teacher (
    Teacher_ID NUMBER PRIMARY KEY,
    Teacher_Name VARCHAR2(150) NOT NULL,
    Email VARCHAR2(150) NOT NULL UNIQUE,
    Phone VARCHAR2(30),
    Department_ID NUMBER NOT NULL,
    CONSTRAINT fk_teacher_department FOREIGN KEY (Department_ID) REFERENCES Department (Department_ID)
);

CREATE TABLE RegularTeacher (
    Regular_Teacher_ID NUMBER PRIMARY KEY,
    Teacher_ID NUMBER NOT NULL UNIQUE,
    CONSTRAINT fk_regular_teacher FOREIGN KEY (Teacher_ID) REFERENCES Teacher (Teacher_ID)
);

CREATE TABLE SubstituteTeacher (
    Substitute_Teacher_ID NUMBER PRIMARY KEY,
    Teacher_ID NUMBER NOT NULL UNIQUE,
    CONSTRAINT fk_substitute_teacher FOREIGN KEY (Teacher_ID) REFERENCES Teacher (Teacher_ID)
);

CREATE TABLE Student (
    Student_ID NUMBER PRIMARY KEY,
    Student_Name VARCHAR2(150) NOT NULL,
    Email VARCHAR2(150) NOT NULL UNIQUE,
    Phone VARCHAR2(30),
    Department_ID NUMBER NOT NULL,
    Semester_ID NUMBER NOT NULL,
    CONSTRAINT fk_student_department FOREIGN KEY (Department_ID) REFERENCES Department (Department_ID),
    CONSTRAINT fk_student_semester FOREIGN KEY (Semester_ID) REFERENCES Semester (Semester_ID)
);

CREATE TABLE Classroom (
    Room_ID NUMBER PRIMARY KEY,
    Room_Number VARCHAR2(30) NOT NULL UNIQUE,
    Building VARCHAR2(100) NOT NULL,
    Capacity NUMBER NOT NULL CHECK (Capacity > 0)
);

CREATE TABLE Enrollment (
    Enrollment_ID NUMBER PRIMARY KEY,
    Student_ID NUMBER NOT NULL,
    Course_ID NUMBER NOT NULL,
    Enrollment_Date DATE DEFAULT SYSDATE NOT NULL,
    CONSTRAINT fk_enrollment_student FOREIGN KEY (Student_ID) REFERENCES Student (Student_ID),
    CONSTRAINT fk_enrollment_course FOREIGN KEY (Course_ID) REFERENCES Course (Course_ID),
    CONSTRAINT uq_enrollment_student_course UNIQUE (Student_ID, Course_ID)
);

CREATE TABLE RegularClassSchedule (
    Schedule_ID NUMBER PRIMARY KEY,
    Course_ID NUMBER NOT NULL,
    Teacher_ID NUMBER NOT NULL,
    Room_ID NUMBER NOT NULL,
    Class_Day VARCHAR2(15) NOT NULL CHECK (Class_Day IN ('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')),
    Start_Time VARCHAR2(5) NOT NULL,
    End_Time VARCHAR2(5) NOT NULL,
    CONSTRAINT fk_schedule_course FOREIGN KEY (Course_ID) REFERENCES Course (Course_ID),
    CONSTRAINT fk_schedule_teacher FOREIGN KEY (Teacher_ID) REFERENCES Teacher (Teacher_ID),
    CONSTRAINT fk_schedule_room FOREIGN KEY (Room_ID) REFERENCES Classroom (Room_ID),
    CONSTRAINT ck_schedule_time CHECK (Start_Time < End_Time)
);

CREATE TABLE CancelledSession (
    Cancel_ID NUMBER PRIMARY KEY,
    Schedule_ID NUMBER NOT NULL UNIQUE,
    Cancel_Date DATE DEFAULT SYSDATE NOT NULL,
    Reason VARCHAR2(30) NOT NULL CHECK (Reason IN ('Leave', 'Public Holiday', 'Exam Clash')),
    CONSTRAINT fk_cancel_schedule FOREIGN KEY (Schedule_ID) REFERENCES RegularClassSchedule (Schedule_ID)
);

CREATE TABLE MakeupClass (
    Makeup_ID NUMBER PRIMARY KEY,
    Cancel_ID NUMBER NOT NULL UNIQUE,
    Makeup_Date DATE NOT NULL,
    Start_Time VARCHAR2(5) NOT NULL,
    End_Time VARCHAR2(5) NOT NULL,
    Teacher_ID NUMBER,
    Room_ID NUMBER,
    CONSTRAINT fk_makeup_cancel FOREIGN KEY (Cancel_ID) REFERENCES CancelledSession (Cancel_ID),
    CONSTRAINT fk_makeup_teacher FOREIGN KEY (Teacher_ID) REFERENCES Teacher (Teacher_ID),
    CONSTRAINT fk_makeup_room FOREIGN KEY (Room_ID) REFERENCES Classroom (Room_ID),
    CONSTRAINT ck_makeup_time CHECK (Start_Time < End_Time)
);

CREATE TABLE Attendance (
    Attendance_ID NUMBER PRIMARY KEY,
    Student_ID NUMBER NOT NULL,
    Makeup_ID NUMBER NOT NULL,
    Attendance_Date DATE DEFAULT SYSDATE NOT NULL,
    Status VARCHAR2(10) NOT NULL CHECK (Status IN ('Present', 'Absent')),
    CONSTRAINT fk_attendance_student FOREIGN KEY (Student_ID) REFERENCES Student (Student_ID),
    CONSTRAINT fk_attendance_makeup FOREIGN KEY (Makeup_ID) REFERENCES MakeupClass (Makeup_ID),
    CONSTRAINT uq_attendance_student_makeup UNIQUE (Student_ID, Makeup_ID)
);

-- Verification queries.
SELECT table_name FROM user_tables ORDER BY table_name;
SELECT sequence_name FROM user_sequences WHERE sequence_name IN (
    'SEQ_DEPARTMENT', 'SEQ_SEMESTER', 'SEQ_COURSE', 'SEQ_TEACHER',
    'SEQ_REGULAR_TEACHER', 'SEQ_SUBSTITUTE_TEACHER', 'SEQ_STUDENT', 'SEQ_ROOM',
    'SEQ_SCHEDULE', 'SEQ_CANCELLED_SESSION', 'SEQ_MAKEUP_CLASS', 'SEQ_ENROLLMENT',
    'SEQ_ATTENDANCE'
) ORDER BY sequence_name;
SELECT column_name FROM user_tab_columns WHERE table_name = 'DEPARTMENT' ORDER BY column_id;
