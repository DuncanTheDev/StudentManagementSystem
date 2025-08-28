<?php
class StudentSubject{
    private $db;

    public function __construct($dbConnection){
        $this->db = $dbConnection;
    }

    public function getSubjects(){
        $query = ("
            SELECT
                subjects.subjectCode,
                subjects.subjectName,
                users.fullName AS teacherName,
                grades.grade
            FROM student_subjects
            JOIN subjects ON student_subjects.subject_id = subjects.id
            LEFT JOIN subject_assignment ON subjects.id = subject_assignment.subject_id
            LEFT JOIN users ON subject_assignment.teacher_id = users.id
            LEFT JOIN grades ON student_subjects.subject_id = grades.subject_id AND student_subjects.student_id = grades.student_id
            WHERE student_subjects.student_id = ?
        ");

        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i",  $_SESSION['user_id']);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function searchSubjects($searchTerm){
        $searchTerm = "%" . $searchTerm . "%";
        $query = ("
            SELECT
                subjects.subjectCode,
                subjects.subjectName,
                users.fullName AS teacherName,
                grades.grade
            FROM student_subjects
            JOIN subjects ON student_subjects.subject_id = subjects.id
            LEFT JOIN subject_assignment ON subjects.id = subject_assignment.subject_id
            LEFT JOIN users ON subject_assignment.teacher_id = users.id
            LEFT JOIN grades ON student_subjects.subject_id = grades.subject_id AND student_subjects.student_id = grades.student_id
            WHERE student_subjects.student_id = ?
            AND
            (
                subjects.subjectCode LIKE ? OR
                subjects.subjectName LIKE ? OR
                users.fullName LIKE ? OR
                grades.grade LIKE ?
            )
        ");
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("issss", $_SESSION['user_id'], $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        return $stmt->get_result();
    }

}
?>