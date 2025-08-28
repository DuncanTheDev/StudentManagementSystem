<?php
class Subjects{
    private $db;

    public function __construct($dbConnection){
        $this->db = $dbConnection;
    }

    public function getMySubjects(){
        $query = "
            SELECT
                subjects.subjectCode,
                subjects.subjectName,
                courses.courseName,
                COUNT(student_subjects.student_id) AS totalStudent
            FROM subject_assignment
            JOIN subjects ON subject_assignment.subject_id = subjects.id
            JOIN courses ON subjects.course_id = courses.id
            LEFT JOIN student_subjects ON student_subjects.subject_id = subjects.id
            WHERE subject_assignment.teacher_id = ?
            GROUP BY subjects.id, subjects.subjectCode, subjects.subjectName, courses.courseName
        ";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function searchSubject($searchTerm){
        $searchTerm = "%" . $searchTerm . "%";
        $stmt = $this->db->prepare("
        SELECT
            subjects.subjectCode,
            subjects.subjectName,
            courses.courseName,
            COUNT(student_subjects.student_id) AS totalStudent
        FROM subject_assignment
        JOIN subjects ON subject_assignment.subject_id = subjects.id
        JOIN courses ON subjects.course_id = courses.id
        LEFT JOIN student_subjects ON student_subjects.subject_id = subjects.id
        WHERE subject_assignment.teacher_id = ? AND (subjects.subjectCode LIKE ? OR subjectName LIKE ? OR courseName LIKE ?)
        GROUP BY subjects.id, subjects.subjectCode, subjects.subjectName, courses.courseName
        ");
        $stmt->bind_param("isss", $_SESSION['user_id'], $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>