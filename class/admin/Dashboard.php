<?php
class Dashboard{
    private $db;

    public function __construct($dbConnection){
        $this->db = $dbConnection;
    }

    public function getTotalCourses(){
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM courses");
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $stmt->close();
        return $total;
    }

    public function getTotalAdmins(){
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin'");
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $stmt->close();
        return $total;
    }

    public function getTotalStudents(){
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role = 'student'");
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $stmt->close();
        return $total;
    }
    public function getTotalTeachers(){
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role = 'teacher'");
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