-- MCMS sample data for the schema in schema.sql.
-- Notification is not seeded because it is not part of the official core schema.

INSERT INTO Department (Department_ID, Department_Name, Office_Location, Contact_Number)
VALUES (seq_department.NEXTVAL, 'Computer Science', 'Building A, Floor 4', '+880-2-1111111');
INSERT INTO Department (Department_ID, Department_Name, Office_Location, Contact_Number)
VALUES (seq_department.NEXTVAL, 'Business Administration', 'Building B, Floor 3', '+880-2-2222222');

INSERT INTO Semester (Semester_ID, Semester_Name)
VALUES (seq_semester.NEXTVAL, 'Fall 2026');
INSERT INTO Semester (Semester_ID, Semester_Name)
VALUES (seq_semester.NEXTVAL, 'Spring 2027');

INSERT INTO Course (Course_ID, Course_Name, Credit, Department_ID)
SELECT seq_course.NEXTVAL, 'Database Systems', 3, Department_ID FROM Department WHERE Department_Name = 'Computer Science';
INSERT INTO Course (Course_ID, Course_Name, Credit, Department_ID)
SELECT seq_course.NEXTVAL, 'Software Engineering', 3, Department_ID FROM Department WHERE Department_Name = 'Computer Science';
INSERT INTO Course (Course_ID, Course_Name, Credit, Department_ID)
SELECT seq_course.NEXTVAL, 'Business Communication', 3, Department_ID FROM Department WHERE Department_Name = 'Business Administration';

INSERT INTO Teacher (Teacher_ID, Teacher_Name, Email, Phone, Department_ID)
SELECT seq_teacher.NEXTVAL, 'Dr. Ayesha Rahman', 'ayesha.rahman@aiub.edu', '+8801711000001', Department_ID FROM Department WHERE Department_Name = 'Computer Science';
INSERT INTO Teacher (Teacher_ID, Teacher_Name, Email, Phone, Department_ID)
SELECT seq_teacher.NEXTVAL, 'Mr. Tanvir Hasan', 'tanvir.hasan@aiub.edu', '+8801711000002', Department_ID FROM Department WHERE Department_Name = 'Computer Science';
INSERT INTO Teacher (Teacher_ID, Teacher_Name, Email, Phone, Department_ID)
SELECT seq_teacher.NEXTVAL, 'Ms. Nusrat Karim', 'nusrat.karim@aiub.edu', '+8801711000003', Department_ID FROM Department WHERE Department_Name = 'Business Administration';

INSERT INTO RegularTeacher (Regular_Teacher_ID, Teacher_ID)
SELECT seq_regular_teacher.NEXTVAL, Teacher_ID FROM Teacher WHERE Email = 'ayesha.rahman@aiub.edu';
INSERT INTO RegularTeacher (Regular_Teacher_ID, Teacher_ID)
SELECT seq_regular_teacher.NEXTVAL, Teacher_ID FROM Teacher WHERE Email = 'tanvir.hasan@aiub.edu';
INSERT INTO SubstituteTeacher (Substitute_Teacher_ID, Teacher_ID)
SELECT seq_substitute_teacher.NEXTVAL, Teacher_ID FROM Teacher WHERE Email = 'nusrat.karim@aiub.edu';

INSERT INTO Student (Student_ID, Student_Name, Email, Phone, Department_ID, Semester_ID)
SELECT seq_student.NEXTVAL, 'Rafi Ahmed', 'rafi.ahmed@student.aiub.edu', '+8801811000001', d.Department_ID, s.Semester_ID
FROM Department d CROSS JOIN Semester s
WHERE d.Department_Name = 'Computer Science' AND s.Semester_Name = 'Fall 2026';
INSERT INTO Student (Student_ID, Student_Name, Email, Phone, Department_ID, Semester_ID)
SELECT seq_student.NEXTVAL, 'Maliha Sultana', 'maliha.sultana@student.aiub.edu', '+8801811000002', d.Department_ID, s.Semester_ID
FROM Department d CROSS JOIN Semester s
WHERE d.Department_Name = 'Computer Science' AND s.Semester_Name = 'Fall 2026';
INSERT INTO Student (Student_ID, Student_Name, Email, Phone, Department_ID, Semester_ID)
SELECT seq_student.NEXTVAL, 'Samiul Islam', 'samiul.islam@student.aiub.edu', '+8801811000003', d.Department_ID, s.Semester_ID
FROM Department d CROSS JOIN Semester s
WHERE d.Department_Name = 'Business Administration' AND s.Semester_Name = 'Spring 2027';

INSERT INTO Classroom (Room_ID, Room_Number, Building, Capacity)
VALUES (seq_room.NEXTVAL, 'AB4-01', 'Building A', 40);
INSERT INTO Classroom (Room_ID, Room_Number, Building, Capacity)
VALUES (seq_room.NEXTVAL, 'AB4-02', 'Building A', 35);
INSERT INTO Classroom (Room_ID, Room_Number, Building, Capacity)
VALUES (seq_room.NEXTVAL, 'BB3-01', 'Building B', 30);

INSERT INTO Enrollment (Enrollment_ID, Student_ID, Course_ID, Enrollment_Date)
SELECT seq_enrollment.NEXTVAL, s.Student_ID, c.Course_ID, DATE '2026-09-01'
FROM Student s CROSS JOIN Course c
WHERE s.Email = 'rafi.ahmed@student.aiub.edu' AND c.Course_Name = 'Database Systems';
INSERT INTO Enrollment (Enrollment_ID, Student_ID, Course_ID, Enrollment_Date)
SELECT seq_enrollment.NEXTVAL, s.Student_ID, c.Course_ID, DATE '2026-09-01'
FROM Student s CROSS JOIN Course c
WHERE s.Email = 'maliha.sultana@student.aiub.edu' AND c.Course_Name = 'Database Systems';
INSERT INTO Enrollment (Enrollment_ID, Student_ID, Course_ID, Enrollment_Date)
SELECT seq_enrollment.NEXTVAL, s.Student_ID, c.Course_ID, DATE '2026-09-01'
FROM Student s CROSS JOIN Course c
WHERE s.Email = 'rafi.ahmed@student.aiub.edu' AND c.Course_Name = 'Software Engineering';
INSERT INTO Enrollment (Enrollment_ID, Student_ID, Course_ID, Enrollment_Date)
SELECT seq_enrollment.NEXTVAL, s.Student_ID, c.Course_ID, DATE '2026-09-01'
FROM Student s CROSS JOIN Course c
WHERE s.Email = 'samiul.islam@student.aiub.edu' AND c.Course_Name = 'Business Communication';

INSERT INTO RegularClassSchedule (Schedule_ID, Course_ID, Teacher_ID, Room_ID, Class_Day, Start_Time, End_Time)
SELECT seq_schedule.NEXTVAL, c.Course_ID, t.Teacher_ID, r.Room_ID, 'Monday', '09:00', '10:30'
FROM Course c CROSS JOIN Teacher t CROSS JOIN Classroom r
WHERE c.Course_Name = 'Database Systems' AND t.Email = 'ayesha.rahman@aiub.edu' AND r.Room_Number = 'AB4-01';
INSERT INTO RegularClassSchedule (Schedule_ID, Course_ID, Teacher_ID, Room_ID, Class_Day, Start_Time, End_Time)
SELECT seq_schedule.NEXTVAL, c.Course_ID, t.Teacher_ID, r.Room_ID, 'Wednesday', '11:00', '12:30'
FROM Course c CROSS JOIN Teacher t CROSS JOIN Classroom r
WHERE c.Course_Name = 'Software Engineering' AND t.Email = 'tanvir.hasan@aiub.edu' AND r.Room_Number = 'AB4-02';
INSERT INTO RegularClassSchedule (Schedule_ID, Course_ID, Teacher_ID, Room_ID, Class_Day, Start_Time, End_Time)
SELECT seq_schedule.NEXTVAL, c.Course_ID, t.Teacher_ID, r.Room_ID, 'Tuesday', '14:00', '15:30'
FROM Course c CROSS JOIN Teacher t CROSS JOIN Classroom r
WHERE c.Course_Name = 'Business Communication' AND t.Email = 'nusrat.karim@aiub.edu' AND r.Room_Number = 'BB3-01';

INSERT INTO CancelledSession (Cancel_ID, Schedule_ID, Cancel_Date, Reason)
SELECT seq_cancelled_session.NEXTVAL, Schedule_ID, DATE '2026-09-08', 'Public Holiday'
FROM RegularClassSchedule rcs JOIN Course c ON c.Course_ID = rcs.Course_ID
WHERE c.Course_Name = 'Database Systems';

INSERT INTO MakeupClass (Makeup_ID, Cancel_ID, Makeup_Date, Start_Time, End_Time, Teacher_ID, Room_ID)
SELECT seq_makeup_class.NEXTVAL, cs.Cancel_ID, DATE '2026-09-15', '09:00', '10:30', t.Teacher_ID, r.Room_ID
FROM CancelledSession cs
JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
JOIN Course c ON c.Course_ID = rcs.Course_ID
JOIN Teacher t ON t.Email = 'ayesha.rahman@aiub.edu'
JOIN Classroom r ON r.Room_Number = 'AB4-01'
WHERE c.Course_Name = 'Database Systems';

INSERT INTO Attendance (Attendance_ID, Student_ID, Makeup_ID, Attendance_Date, Status)
SELECT seq_attendance.NEXTVAL, s.Student_ID, m.Makeup_ID, DATE '2026-09-15', 'Present'
FROM Student s CROSS JOIN MakeupClass m
JOIN CancelledSession cs ON cs.Cancel_ID = m.Cancel_ID
JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
JOIN Course c ON c.Course_ID = rcs.Course_ID
WHERE s.Email = 'rafi.ahmed@student.aiub.edu' AND c.Course_Name = 'Database Systems';
INSERT INTO Attendance (Attendance_ID, Student_ID, Makeup_ID, Attendance_Date, Status)
SELECT seq_attendance.NEXTVAL, s.Student_ID, m.Makeup_ID, DATE '2026-09-15', 'Absent'
FROM Student s CROSS JOIN MakeupClass m
JOIN CancelledSession cs ON cs.Cancel_ID = m.Cancel_ID
JOIN RegularClassSchedule rcs ON rcs.Schedule_ID = cs.Schedule_ID
JOIN Course c ON c.Course_ID = rcs.Course_ID
WHERE s.Email = 'maliha.sultana@student.aiub.edu' AND c.Course_Name = 'Database Systems';

COMMIT;

SELECT 'Department' AS table_name, COUNT(*) AS row_count FROM Department
UNION ALL SELECT 'Semester', COUNT(*) FROM Semester
UNION ALL SELECT 'Course', COUNT(*) FROM Course
UNION ALL SELECT 'Teacher', COUNT(*) FROM Teacher
UNION ALL SELECT 'RegularTeacher', COUNT(*) FROM RegularTeacher
UNION ALL SELECT 'SubstituteTeacher', COUNT(*) FROM SubstituteTeacher
UNION ALL SELECT 'Student', COUNT(*) FROM Student
UNION ALL SELECT 'Classroom', COUNT(*) FROM Classroom
UNION ALL SELECT 'Enrollment', COUNT(*) FROM Enrollment
UNION ALL SELECT 'RegularClassSchedule', COUNT(*) FROM RegularClassSchedule
UNION ALL SELECT 'CancelledSession', COUNT(*) FROM CancelledSession
UNION ALL SELECT 'MakeupClass', COUNT(*) FROM MakeupClass
UNION ALL SELECT 'Attendance', COUNT(*) FROM Attendance;
