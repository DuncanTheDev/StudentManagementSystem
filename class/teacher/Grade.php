    <?php
    class Grade{
        private $db;

        public function __construct($dbConnection){
            $this->db = $dbConnection;
        }

        public function enterGrade($studentName, $subjectName, $grade){
            if(empty($studentName) || empty($subjectName) || empty($grade)){
                throw new Exception("All fields are required");
            }
            $validGrades = ['pass', 'fail'];
            if (!in_array(strtolower($grade), $validGrades)) {
                throw new Exception("Grade must be either 'Pass' or 'Fail'");
            }

            $stmt = $this->db->prepare("SELECT id FROM users WHERE fullName = ? AND role = 'student'");
            $stmt->bind_param("s", $studentName);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Student not found");
            }
            $stmt->bind_result($studentID);
            $stmt->fetch();
            $stmt->close();

            $stmt = $this->db->prepare("SELECT id FROM subjects WHERE subjectName = ?");
            $stmt->bind_param("s", $subjectName);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Subject not found");
            }
            $stmt->bind_result($subjectID);
            $stmt->fetch();
            $stmt->close();

            $stmt = $this->db->prepare("SELECT id FROM subject_assignment WHERE subject_id = ? AND teacher_id = ?");
            $stmt->bind_param("ii", $subjectID, $_SESSION['user_id']);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Not assigned to the subject");
            }
            $stmt->close();

            $stmt = $this->db->prepare("SELECT id FROM student_subjects WHERE student_id = ? AND subject_id = ?");
            $stmt->bind_param("ii", $studentID, $subjectID);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Student not enrolled");
            }
            $stmt->close();

            $stmt = $this->db->prepare("SELECT id FROM grades WHERE student_id = ? AND subject_id = ?");
            $stmt->bind_param("ii", $studentID, $subjectID);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows > 0){
                throw new Exception("Student already Graded");
            }
            $stmt->close();

            $stmt = $this->db->prepare("INSERT INTO grades(student_id, subject_id, grade) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $studentID, $subjectID, $grade);
            if(!$stmt->execute()){
                throw new Exception("Failed to enter grade");
            }
            $stmt->close();
            return true;
        }

        public function editGrade($studentName, $subjectName, $grade){
            if(empty($studentName) || empty($subjectName) || empty($grade)){
                throw new Exception("All fields are required");
            }
            $validGrades = ['pass', 'fail'];
            if (!in_array(strtolower($grade), $validGrades)) {
                throw new Exception("Grade must be either 'Pass' or 'Fail'");
            }

            $stmt = $this->db->prepare("SELECT id FROM users WHERE fullName = ? AND role = 'student'");
            $stmt->bind_param("s", $studentName);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Student not found");
            }
            $stmt->bind_result($studentID);
            $stmt->fetch();
            $stmt->close();

            $stmt = $this->db->prepare("SELECT id FROM subjects WHERE subjectName = ?");
            $stmt->bind_param("s", $subjectName);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Subject not found");
            }
            $stmt->bind_result($subjectID);
            $stmt->fetch();
            $stmt->close();

            $stmt = $this->db->prepare("SELECT id FROM subject_assignment WHERE subject_id = ? AND teacher_id = ?");
            $stmt->bind_param("ii", $subjectID, $_SESSION['user_id']);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Not assigned to the subject");
            }
            $stmt->close();

            $stmt = $this->db->prepare("SELECT id FROM student_subjects WHERE student_id = ? AND subject_id = ?");
            $stmt->bind_param("ii", $studentID, $subjectID);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Student not enrolled");
            }
            $stmt->close();

            $stmt = $this->db->prepare("SELECT id FROM grades WHERE student_id = ? AND subject_id = ?");
            $stmt->bind_param("ii", $studentID, $subjectID);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Grade record not found");
            }
            $stmt->bind_result($gradeID);
            $stmt->fetch();
            $stmt->close();

            $stmt = $this->db->prepare("UPDATE grades SET grade = ? WHERE id = ?");
            $stmt->bind_param("si", $grade, $gradeID);
            if(!$stmt->execute()){
                throw new Exception("Failed to update grade");
            }
            $stmt->close();
            return true;
        }

        public function deleteGrade($studentName, $subjectName){
            if(empty($studentName) || empty($subjectName)){
                throw new Exception("All fields are required");
            }

            $stmt = $this->db->prepare("SELECT id FROM users WHERE fullName = ? AND role = 'student'");
            $stmt->bind_param("s", $studentName);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Student not found");
            }
            $stmt->bind_result($studentID);
            $stmt->fetch();
            $stmt->close();

            $stmt = $this->db->prepare("SELECT id FROM subjects WHERE subjectName = ?");
            $stmt->bind_param("s", $subjectName);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Subject not found");
            }
            $stmt->bind_result($subjectID);
            $stmt->fetch();
            $stmt->close();

            $stmt = $this->db->prepare("SELECT id FROM
             grades WHERE student_id = ? AND subject_id = ?");
            $stmt->bind_param("ii", $studentID, $subjectID);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows === 0){
                throw new Exception("Not yet graded");
            }

            $stmt = $this->db->prepare("DELETE FROM grades WHERE student_id = ? AND subject_id = ?");
            $stmt->bind_param("ii", $studentID, $subjectID);
            if(!$stmt->execute()){
                throw new Exception("Failed to delete grade");
            }
            $stmt->close();
            return true;
        }

        public function getStudents($teacherID){
            $query = "
                SELECT
                    DISTINCT u.fullName AS studentName,
                    s.subjectName AS subjectName,
                    g.grade AS grade
                FROM subject_assignment sa
                INNER JOIN subjects s ON sa.subject_id = s.id
                INNER JOIN student_subjects ss ON ss.subject_id = s.id
                INNER JOIN users u ON ss.student_id = u.id AND u.role = 'student'
                LEFT JOIN grades g ON g.student_id = u.id AND g.subject_id = s.id
                WHERE sa.teacher_id = ?
                ORDER BY u.fullName, s.subjectName
            ";

            $stmt = $this->db->prepare($query);
            $stmt->bind_param("i", $teacherID);
            $stmt->execute();
            return $stmt->get_result();
        }

        public function searchStudent($teacherID, $searchTerm){
            $searchTerm = "%" . $searchTerm . "%";
            $query = "
                SELECT
                    DISTINCT users.fullName AS studentName,
                    subjects.subjectName AS subjectName,
                    grades.grade AS grade
                FROM subject_assignment
                INNER JOIN subjects ON subject_assignment.subject_id = subjects.id
                INNER JOIN student_subjects ON student_subjects.subject_id = subjects.id
                INNER JOIN users ON student_subjects.student_id = users.id AND users.role = 'student'
                LEFT JOIN grades ON grades.student_id = u.id AND grades.subject_id = subjects.id
                WHERE subject_assignment.teacher_id = ?
                AND (
                    users.fullName LIKE ?
                    OR subjects.subjectName LIKE ?
                    OR grades.grade LIKE ?
                )
                ORDER BY u.fullName, s.subjectName
            ";
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("isss", $teacherId, $searchTerm, $searchTerm, $searchTerm);
            $stmt->execute();
            return $stmt->get_result();
        }
    }
?>