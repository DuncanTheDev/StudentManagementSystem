<?php
class Student{
    private $db;

    public function __construct($dbConnection){
        $this->db = $dbConnection;
    }

    public function getStudents($teacherId) {
        $query = "
            SELECT 
                users.userCode,
                users.fullName,
                users.email,
                MIN(enrollments.date_enrolled) AS date_enrolled
            FROM users
            JOIN student_subjects ON users.id = student_subjects.student_id
            JOIN subjects ON student_subjects.subject_id = subjects.id
            JOIN subject_assignment ON subjects.id = subject_assignment.subject_id
            JOIN enrollments ON enrollments.student_id = users.id AND enrollments.course_id = subjects.course_id
            WHERE users.role = 'student' 
            AND subject_assignment.teacher_id = ?
            GROUP BY users.userCode, users.fullName, users.email
            ORDER BY users.fullName
        ";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $teacherId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function searchStudents($teacherId, $searchTerm) {
    $searchTerm = "%" . $searchTerm . "%";
        $query = "
            SELECT 
                users.userCode,
                users.fullName,
                users.email,
                MIN(enrollments.date_enrolled) AS date_enrolled
            FROM users
            JOIN student_subjects ON users.id = student_subjects.student_id
            JOIN subjects ON student_subjects.subject_id = subjects.id
            JOIN subject_assignment ON subjects.id = subject_assignment.subject_id
            JOIN enrollments ON enrollments.student_id = users.id AND enrollments.course_id = subjects.course_id
            WHERE users.role = 'student'
            AND subject_assignment.teacher_id = ?
            AND (
                    users.fullName LIKE ?
                    OR users.email LIKE ?
                    OR subjects.subjectName LIKE ?
                    OR enrollments.date_enrolled LIKE ?
                )
            GROUP BY users.userCode, users.fullName, users.email
            ORDER BY users.fullName
        ";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param("issss", $teacherId, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        return $stmt->get_result();
    }


}
?>