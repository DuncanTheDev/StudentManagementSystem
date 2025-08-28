<?php 
class Enrollment{
    private $db;

    public function __construct($dbConnection){
        $this->db = $dbConnection;
    }

    public function enrollCourse($studentName, $courseName){
        if(empty($studentName) || empty($courseName)){
            throw new Exception("All fields are required");
        }

        $stmt = $this->db->prepare("SELECT id FROM users WHERE fullName = ?");
        $stmt->bind_param("s", $studentName);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Student does not exist");
        }
        $stmt->bind_result($studentID);
        $stmt->fetch();
        $stmt->close();

        $stmt = $this->db->prepare("SELECT id FROM courses WHERE courseName = ?");
        $stmt->bind_param("s", $courseName);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Course does not exist");
        }
        $stmt->bind_result($courseID);
        $stmt->fetch();
        $stmt->close();

        $stmt = $this->db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
        $stmt->bind_param("ii", $studentID, $courseID);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0){
            throw new Exception("Student Already Enrolled");
        }
        $stmt->close();

        $stmt = $this->db->prepare("INSERT INTO enrollments(student_id, course_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $studentID, $courseID);
        if(!$stmt->execute()){
            throw new Exception("Failed to enroll student" .$this->db->error);
        }
        $stmt->close();
        return true;
    }

    public function editEnrollCourse($id, $studentName, $courseName){
        if(empty($id) || empty($studentName) || empty($courseName)){
            throw new Exception("All fields are required");
        }

        $stmt = $this->db->prepare("SELECT id FROM users WHERE fullName = ?");
        $stmt->bind_param("s", $studentName);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Student does not exist");
        }
        $stmt->bind_result($studentID);
        $stmt->fetch();
        $stmt->close();

        $stmt = $this->db->prepare("SELECT id FROM courses WHERE courseName = ?");
        $stmt->bind_param("s", $courseName);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Course does not exist");
        }
        $stmt->bind_result($courseID);
        $stmt->fetch();
        $stmt->close();

        $stmt = $this->db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
        $stmt->bind_param("ii", $studentID, $courseID);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0){
            throw new Exception("Student Already Enrolled");
        }
        $stmt->close();

        $stmt = $this->db->prepare("SELECT id FROM enrollments WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("ID does not exist");
        }
        $stmt->close();

        $stmt = $this->db->prepare("UPDATE enrollments SET student_id = ?, course_id = ? WHERE id = ?");
        $stmt->bind_param("iii", $studentID, $courseID, $id);
        if(!$stmt->execute()){
            throw new Excetion("Failed to edit" .$this->db->error);
        }
        $stmt->close();
        return true;
        
    }

    public function deleteEnrollment($id){
        if(empty($id)){
            throw new Exception("All fields are required");
        }

        $stmt = $this->db->prepare("SELECT id FROM enrollments WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("ID does not exist");
        }
        $stmt->close();

        $stmt = $this->db->prepare("DELETE FROM enrollments WHERE id = ?");
        $stmt->bind_param("i", $id);
        if(!$stmt->execute()){
            throw new Exception("Failed to Delete" .$this->db->error);
        }
        $stmt->close();
        return true;
    }

    public function getEnrollments(){
        $stmt = $this->db->prepare("
            SELECT
                enrollments.id AS id,
                users.fullName AS studentName,
                courses.courseName AS courseName,
                enrollments.date_enrolled AS dateEnrolled
            FROM enrollments
            JOIN users ON enrollments.student_id = users.id
            JOIN courses ON enrollments.course_id = courses.id
        ");
        $stmt->execute();
        return $stmt->get_result();
    }


    public function enrollSubject($studentName, $subjectName){
        if(empty($studentName) || empty($subjectName)){
            throw new Exception("All fields are required");
        }

        $stmt = $this->db->prepare("SELECT id FROM users WHERE fullName = ?");
        $stmt->bind_param("s", $studentName);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Student does not exist");
        }
        $stmt->bind_result($studentID);
        $stmt->fetch();
        $stmt->close();

        $stmt = $this->db->prepare("SELECT id, course_id FROM subjects WHERE subjectName = ?");
        $stmt->bind_param("s", $subjectName);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Subject does not exist");
        }
        $stmt->bind_result($subjectID, $subjectCourseID);
        $stmt->fetch();
        $stmt->close();

        $stmt = $this->db->prepare("SELECT id from student_subjects WHERE student_id = ? AND subject_id = ?");
        $stmt->bind_param("ii", $studentID, $subjectID);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0){
            throw new Exception("Already enrolled to subject");
        }
        $stmt->close();

        $stmt = $this->db->prepare("SELECT course_id FROM enrollments WHERE student_id = ?");
        $stmt->bind_param("i", $studentID);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Student is not enrolled");
        }
        $stmt->bind_result($studentCourseID);
        $stmt->fetch();
        $stmt->close();

        if($studentCourseID !== $subjectCourseID){
            throw new Exception("Cannot enroll this subject");
        }

        $stmt = $this->db->prepare("INSERT INTO student_subjects(student_id, subject_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $studentID, $subjectID);
        if(!$stmt->execute()){
            throw new Exception("Failed do enrolled subject" .$this->db->error);
        }
        $stmt->close();
        return true;
    }
    
    public function editEnrollSubject($id, $studentName, $subjectName){
        if(empty($id) || empty($studentName) || empty($subjectName)){
            throw new Exception("All fields are required");
        }

        $stmt = $this->db->prepare("SELECT id FROM users WHERE fullName = ?");
        $stmt->bind_param("s", $studentName);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Student does not exist");
        }
        $stmt->bind_result($studentID);
        $stmt->fetch();
        $stmt->close();

        $stmt = $this->db->prepare("SELECT id, course_id FROM subjects WHERE subjectName = ?");
        $stmt->bind_param("s", $subjectName);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Subject does not exist");
        }
        $stmt->bind_result($subjectID, $subjectCourseID);
        $stmt->fetch();
        $stmt->close();

        $stmt = $this->db->prepare("SELECT id, subject_id from student_subjects WHERE student_id = ? AND subject_id = ?");
        $stmt->bind_param("ii", $studentID, $subjectID);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0){
            throw new Exception("Already enrolled to subject");
        }
        $stmt->close();

        $stmt = $this->db->prepare("SELECT course_id FROM enrollments WHERE student_id = ?");
        $stmt->bind_param("i", $studentID);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("Student is not enrolled");
        }
        $stmt->bind_result($studentCourseID);
        $stmt->fetch();
        $stmt->close();

        if($studentCourseID !== $subjectCourseID){
            throw new Exception("Cannot enroll this subject");
        }

        $stmt = $this->db->prepare("SELECT id FROM student_subjects WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("ID does not exist");
        }
        $stmt->close();

        $stmt = $this->db->prepare("UPDATE student_subjects SET student_id = ?, subject_id = ? WHERE id = ?");
        $stmt->bind_param("iii", $studentID, $subjectID, $id);
        if(!$stmt->execute()){
            throw new Exception("Failed to edit" .$this->db->error);
        }
        $stmt->close();
        return true;
    }

    public function deleteEnrollSubject($id){
        if(empty($id)){
            throw new Exception("all fields are required");
        }
        
        $stmt = $this->db->prepare("SELECT id FROM student_subjects WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows === 0){
            throw new Exception("ID does not exist");
        }
        $stmt->close();

        $stmt = $this->db->prepare("DELETE FROM student_subjects WHERE id = ?");
        $stmt->bind_param("i", $id);
        if(!$stmt->execute()){
            throw new Exception("Failed to delete" .$this->db->error);
        }
        $stmt->close();
        return true;
    }

    public function getEnrollSubjects(){
        $stmt = $this->db->prepare("
            SELECT
                student_subjects.id AS id,
                users.fullName AS studentName,
                subjects.subjectName as subjectName,
                subjects.subjectCode AS subjectCode
            FROM student_subjects
            JOIN users ON student_subjects.student_id = users.id
            JOIN subjects ON student_subjects.subject_id = subjects.id
        ");
        $stmt->execute();
        return $stmt->get_result();
    }

    public function searchEnrollCourse($searchTerm){
        $searchTerm = "%" . $searchTerm . "%";
        $stmt = $this->db->prepare("SELECT * FROM enrollments WHERE id LIKE ? OR student_id LIKE ? OR course_id LIKE ?");
        $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function searchEnrollSubject($searchTerm){
        $searchTerm = "%" . $searchTerm . "%";
        $stmt = $this->db->prepare("SELECT * FROM student_subjects WHERE id LIKE ? OR student_id LIKE ? OR subject_id LIKE ?");
        $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>