<?php
class TeacherDashboard{
    private $db;

    public function __construct($dbConnection){
        $this->db = $dbConnection;
    }

    public function getTotalStudents($teacherID){
        $stmt = $this-> db->prepare("
            SELECT COUNT(DISTINCT student_subjects.student_id) AS total_students
            FROM subject_assignment subject_assignment
            JOIN student_subjects ON subject_assignment.subject_id = student_subjects.subject_id
            WHERE subject_assignment.teacher_id = ?
        ");
        $stmt->bind_param("i", $teacherID);
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $stmt->close();
        return $total;
    }

    public function getTotalSubjectsAssign($teacherID){
        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT subject_id) AS total_subjects
            FROM subject_assignment
            WHERE teacher_id = ?
        ");
        $stmt->bind_param("i", $teacherID);
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $stmt->close();
        return $total;
    }

    public function getTotalCourseAssign($teacherID){
        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT course_id) AS total_course
            FROM course_assignment
            WHERE teacher_id = ?
        ");
        $stmt->bind_param("i", $teacherID);
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $stmt->close();
        return $total;
    }

    public function getRecentActivities($userID, $limit = 5){
        $stmt = $this->db->prepare("
            SELECT action, description, timestamp
            FROM activity_log
            WHERE user_id = ?
            ORDER BY timestamp DESC
            LIMIT ?
        ");
        $stmt->bind_param("ii", $userID, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result;
    }


    public function activityLog($userID, $action, $description){
        $stmt = $this->db->prepare("INSERT INTO activity_log(user_id, action, description) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $userID, $action, $description);
        $stmt->execute();
        $stmt->close();
    }
}
?>