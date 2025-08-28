<?php 
class StudentDashboard{
    private $db;

    public function __construct($dbConnection){
        $this->db = $dbConnection;
    }

    public function getTotalSubjects($studentID){
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT subject_id) FROM student_subjects WHERE student_id = ?");
        $stmt->bind_param("i", $studentID);
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $stmt->close();
        return $total;
    }
}
?>